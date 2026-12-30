<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Product;
use App\Models\SalesOrderC;
use App\Models\SalesOrderD;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SalesOrderController extends Controller
{
    public function SalesOrderAll()
    {
        $salesOrders = SalesOrderC::with('clientLink')
            ->orderByDesc('sONumber')
            ->get();

        return view('backend.salesOrder.salesOrderC_all', compact('salesOrders'));
    }

    public function SalesOrderAdd()
    {
        $clients = Client::where('status', 1)->orderBy('name')->get();
        $products = Product::with('codeRateLink')
            ->orderBy('family')
            ->orderBy('description')
            ->get()
            ->map(fn (Product $product) => [
                'code' => (string) $product->code,
                'description' => (string) $product->description,
                'unit' => (string) $product->unit,
                'taxRateCode' => $product->taxRateCode,
                'taxRate' => (float) ($product->codeRateLink?->taxRate ?? 0),
                'quantity' => (float) ($product->quantity ?? 0),
                'salePrice' => (float) ($product->salePrice ?? 0),
            ])
            ->values();

        return view('backend.salesOrder.salesOrderC_add', compact('clients', 'products'));
    }

    public function SalesOrderStore(Request $request)
    {
        $validated = $request->validate([
            'sODate' => ['required', 'date'],
            'clientCode' => ['required', Rule::exists(Client::class, 'code')],
            'sOObservation' => ['nullable', 'string'],
            'financialDiscount' => ['nullable', 'numeric', 'min:0'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.productCode' => ['required', Rule::exists(Product::class, 'code')],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0'],
        ], [
            'lines.required' => 'A encomenda tem de ter pelo menos uma linha.',
        ]);

        $codes = collect($validated['lines'])->pluck('productCode')->unique();
        $products = Product::with('codeRateLink')
            ->whereIn('code', $codes)
            ->get()
            ->keyBy('code');

        $totalNet = 0;
        $totalTax = 0;
        $detailRows = [];

        foreach (collect($validated['lines'])->values() as $line) {
            $product = $products[$line['productCode']] ?? null;
            if ($product === null) {
                throw ValidationException::withMessages([
                    'lines' => 'Existe um artigo inválido na encomenda.',
                ]);
            }

            $quantity = (float) $line['quantity'];
            $unitPrice = round((float) ($product->salePrice ?? 0), 2);
            $taxRate = (float) ($product->codeRateLink?->taxRate ?? 0);
            $lineNet = round($quantity * $unitPrice, 2);
            $lineTax = round($lineNet * ($taxRate / 100), 2);
            $totalNet += $lineNet;
            $totalTax += $lineTax;
            $detailRows[] = [
                'productCode' => $product->code,
                'productFamily' => $product->family,
                'productUnit' => $product->unit,
                'taxRateCode' => $product->taxRateCode,
                'taxRate' => $taxRate,
                'quantity' => $quantity,
                'unitPrice' => $unitPrice,
                'status' => 0,
                'created_by' => Auth::id(),
                'created_at' => now(),
                'updated_at' => now(),
            ];
        }

        $discount = round((float) ($validated['financialDiscount'] ?? 0), 2);
        $number = DB::transaction(function () use ($validated, $discount, $totalNet, $totalTax, $detailRows) {
            $number = ((int) SalesOrderC::lockForUpdate()->max('sONumber')) + 1;
            SalesOrderC::create([
                'sONumber' => $number,
                'clientCode' => $validated['clientCode'],
                'sODate' => $validated['sODate'],
                'sOObservation' => $validated['sOObservation'] ?? null,
                'financialDiscount' => $discount,
                'totalNet' => round($totalNet, 2),
                'totalTax' => round($totalTax, 2),
                'totalGross' => max(round($totalNet + $totalTax - $discount, 2), 0),
                'status' => 0,
                'created_by' => Auth::id(),
            ]);
            SalesOrderD::insert(
                array_map(
                    fn (array $row) => ['sONumber' => $number] + $row,
                    $detailRows,
                ),
            );

            return $number;
        });

        return redirect()->route('salesOrder.all')->with([
            'message' => 'Encomenda de venda '.$number.' gravada como rascunho.',
            'alert-type' => 'success',
        ]);
    }

    public function SalesOrderConfirm(SalesOrderC $salesOrder)
    {
        if ($salesOrder->status === 1) {
            return redirect()->route('salesOrder.all')->with([
                'message' => 'A encomenda já se encontra confirmada.',
                'alert-type' => 'info',
            ]);
        }

        try {
            DB::transaction(function () use ($salesOrder) {
                $order = SalesOrderC::whereKey($salesOrder->id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $lines = SalesOrderD::where('sONumber', $order->sONumber)
                    ->lockForUpdate()
                    ->get();

                $quantitiesByProduct = $lines->groupBy('productCode')->map(
                    fn ($productLines) => (float) $productLines->sum('quantity'),
                );

                foreach ($quantitiesByProduct as $productCode => $quantity) {
                    $product = Product::where('code', $productCode)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ((float) $product->quantity < $quantity) {
                        throw ValidationException::withMessages([
                            'stock' => 'Stock insuficiente para o artigo '.$productCode.'.',
                        ]);
                    }
                }

                foreach ($quantitiesByProduct as $productCode => $quantity) {
                    Product::where('code', $productCode)
                        ->decrement('quantity', $quantity);
                }

                foreach ($lines as $line) {
                    $line->update([
                        'status' => 1,
                        'updated_by' => Auth::id(),
                    ]);
                }

                $order->update([
                    'status' => 1,
                    'updated_by' => Auth::id(),
                ]);
            });
        } catch (ValidationException $exception) {
            return redirect()->route('salesOrder.all')->withErrors($exception->errors());
        }

        return redirect()->route('salesOrder.all')->with([
            'message' => 'Encomenda '.$salesOrder->sONumber.' confirmada e stock atualizado.',
            'alert-type' => 'success',
        ]);
    }

    public function SalesOrderDelete($id)
    {
        $salesOrder = SalesOrderC::findOrFail($id);
        if ($salesOrder->status === 1) {
            return redirect()->route('salesOrder.all')->with([
                'message' => 'Não é possível apagar uma encomenda confirmada.',
                'alert-type' => 'error',
            ]);
        }

        DB::transaction(function () use ($salesOrder) {
            SalesOrderD::where('sONumber', $salesOrder->sONumber)->delete();
            $salesOrder->delete();
        });

        return redirect()->route('salesOrder.all')->with([
            'message' => 'Encomenda '.$salesOrder->sONumber.' apagada.',
            'alert-type' => 'success',
        ]);
    }

    public function SalesOrderPdf($id)
    {
        $salesOrder = SalesOrderC::with(['clientLink', 'detailLines.productLink'])
            ->findOrFail($id);

        if ($salesOrder->status !== 1) {
            abort(404);
        }

        $detailLines = $salesOrder->detailLines->sortBy('id')->values()->map(function ($line) {
            $lineNet = round($line->quantity * $line->unitPrice, 2);
            $taxRate = (float) $line->taxRate;

            return [
                'productCode' => $line->productCode,
                'description' => $line->productLink?->description ?? '',
                'unit' => $line->productUnit,
                'quantity' => (float) $line->quantity,
                'unitPrice' => (float) $line->unitPrice,
                'taxRateCode' => $line->taxRateCode,
                'taxRate' => $taxRate,
                'lineNet' => $lineNet,
                'lineTax' => round($lineNet * ($taxRate / 100), 2),
            ];
        });
        $taxSummary = $detailLines->groupBy('taxRateCode')->map(fn ($lines, $code) => [
            'taxRateCode' => $code,
            'taxRate' => $lines->first()['taxRate'],
            'taxAmount' => round($lines->sum('lineTax'), 2),
        ])->sortBy('taxRateCode')->values();
        $logoBase64 = 'data:image/png;base64,'.base64_encode(
            file_get_contents(public_path('logotipos/erp4u.png')),
        );

        $pdf = Pdf::loadView(
            'backend.salesOrder.salesOrderC_pdf',
            compact('salesOrder', 'detailLines', 'taxSummary', 'logoBase64'),
        )->setPaper('a4', 'portrait');

        return $pdf->stream('fatura-'.$salesOrder->sONumber.'.pdf');
    }
}
