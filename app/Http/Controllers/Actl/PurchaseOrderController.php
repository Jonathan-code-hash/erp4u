<?php

namespace App\Http\Controllers\Actl;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\PurchaseOrderC;
use App\Models\PurchaseOrderD;
use App\Models\Supplier;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PurchaseOrderController extends Controller
{
    public function PurchaseOrderAll()
    {
        $purchaseOrders = PurchaseOrderC::with('supplierLink')->orderByDesc('pONumber')->get();

        return view('backend.purchaseOrder.purchaseOrderC_all', compact('purchaseOrders'));
    }

    public function PurchaseOrderAdd()
    {
        $suppliers = Supplier::orderBy('name')->get();
        $products = $this->getProductsForForm();
        $initialLines = collect(old('lines', []))->values();

        return view(
            'backend.purchaseOrder.purchaseOrderC_add',
            compact('suppliers', 'products', 'initialLines')
        );
    }

    private function getProductsForForm()
    {
        return Product::with('codeRateLink')->orderBy('family')->orderBy('description')->get()
            ->map(fn ($p) => [
                'code' => (string) $p->code,
                'description' => (string) $p->description,
                'unit' => (string) $p->unit,
                'taxRateCode' => $p->taxRateCode,
                'taxRate' => (float) ($p->codeRateLink?->taxRate ?? 0),
            ])->values();
    }

    private function calculatePurchaseOrderPayload(array $validated): array
    {
        $codes = collect($validated['lines'])->pluck('productCode');
        $products = Product::with('codeRateLink')->whereIn('code', $codes)->get()->keyBy('code');
        $now = now();
        $totalNet = 0;
        $totalTax = 0;
        $detailRows = [];
        foreach (collect($validated['lines'])->values() as $line) {
            $product = $products[$line['productCode']];
            $quantity = (float) $line['quantity'];
            $unitPrice = (float) $line['unitPrice'];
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
                'created_by' => Auth::id(),
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        $discount = round((float) ($validated['financialDiscount'] ?? 0), 2);

        return [
            'financialDiscount' => $discount,
            'totalNet' => round($totalNet, 2),
            'totalTax' => round($totalTax, 2),
            'totalGross' => max(round($totalNet + $totalTax - $discount, 2), 0),
            'detailRows' => $detailRows,
        ];
    }

    private function validatePurchaseOrderRequest(Request $request, $ignoreId = null)
    {
        $rules = [
            'pODate' => ['required', 'date'],
            'supplierCode' => ['required', Rule::exists(Supplier::class, 'code')],
            'pOObservation' => ['nullable', 'string'],
            'financialDiscount' => ['nullable', 'numeric', 'min:0'],
            'lines' => ['required', 'array', 'min:1'],
            'lines.*.productCode' => ['required', Rule::exists(Product::class, 'code')],
            'lines.*.quantity' => ['required', 'numeric', 'gt:0'],
            'lines.*.unitPrice' => ['required', 'numeric', 'min:0'],
        ];
        if ($ignoreId) {
            $rules['pONumber'] = [
                'required',
                'integer',
                Rule::unique(PurchaseOrderC::class, 'pONumber')->ignore($ignoreId),
            ];
        }

        return $request->validate($rules, [
            'pONumber.unique' => 'Já existe uma encomenda com esse n.º.',
            'lines.required' => 'A encomenda tem de ter pelo menos uma linha.',
        ]);
    }

    public function PurchaseOrderStore(Request $request)
    {
        $validated = $this->validatePurchaseOrderRequest($request);
        $calculated = $this->calculatePurchaseOrderPayload($validated);
        $numero = DB::transaction(function () use ($validated, $calculated) {
            $numero = ((int) PurchaseOrderC::lockForUpdate()->max('pONumber')) + 1;
            PurchaseOrderC::create([
                'pONumber' => $numero,
                'supplierCode' => $validated['supplierCode'],
                'pODate' => $validated['pODate'],
                'pOObservation' => $validated['pOObservation'] ?? null,
                'financialDiscount' => $calculated['financialDiscount'],
                'totalNet' => $calculated['totalNet'],
                'totalTax' => $calculated['totalTax'],
                'totalGross' => $calculated['totalGross'],
                'created_by' => Auth::id(),
            ]);
            $linhas = array_map(fn ($linha) => ['pONumber' => $numero] + $linha, $calculated['detailRows']);
            PurchaseOrderD::insert($linhas);

            return $numero;
        });

        return redirect()->route('purchaseOrder.all')->with([
            'message' => 'Encomenda '.$numero.' gravada.',
            'alert-type' => 'success',
        ]);
    }

    public function PurchaseOrderEdit($id)
    {
        $purchaseOrder = PurchaseOrderC::with('detailLines')->findOrFail($id);
        $suppliers = Supplier::orderBy('name')->get();
        $products = $this->getProductsForForm();
        $initialLines = $purchaseOrder->detailLines->sortBy('id')->values()->map(fn ($l) => [
            'productCode' => $l->productCode,
            'quantity' => (float) $l->quantity,
            'unitPrice' => (float) $l->unitPrice,
        ]);

        return view(
            'backend.purchaseOrder.purchaseOrderC_edit',
            compact('purchaseOrder', 'suppliers', 'products', 'initialLines')
        );
    }

    public function PurchaseOrderUpdate(Request $request)
    {
        $purchaseOrder = PurchaseOrderC::findOrFail($request->id);
        $validated = $this->validatePurchaseOrderRequest($request, $purchaseOrder->id);
        $calculated = $this->calculatePurchaseOrderPayload($validated);
        $originalPONumber = $purchaseOrder->pONumber;
        DB::transaction(function () use ($purchaseOrder, $validated, $calculated, $originalPONumber) {
            PurchaseOrderD::where('pONumber', $originalPONumber)->delete();
            $purchaseOrder->update([
                'pONumber' => $validated['pONumber'],
                'supplierCode' => $validated['supplierCode'],
                'pODate' => $validated['pODate'],
                'pOObservation' => $validated['pOObservation'] ?? null,
                'financialDiscount' => $calculated['financialDiscount'],
                'totalNet' => $calculated['totalNet'],
                'totalTax' => $calculated['totalTax'],
                'totalGross' => $calculated['totalGross'],
                'updated_by' => Auth::id(),
            ]);
            $linhas = array_map(
                fn ($linha) => ['pONumber' => $validated['pONumber']] + $linha,
                $calculated['detailRows']
            );
            PurchaseOrderD::insert($linhas);
        });

        return redirect()->route('purchaseOrder.all')->with([
            'message' => 'Encomenda '.$validated['pONumber'].' atualizada.',
            'alert-type' => 'success',
        ]);
    }

    public function PurchaseOrderDelete($id)
    {
        $purchaseOrder = PurchaseOrderC::findOrFail($id);
        DB::transaction(function () use ($purchaseOrder) {
            PurchaseOrderD::where('pONumber', $purchaseOrder->pONumber)->delete();
            $purchaseOrder->delete();
        });

        return redirect()->route('purchaseOrder.all')->with([
            'message' => 'Encomenda '.$purchaseOrder->pONumber.' eliminada.',
            'alert-type' => 'success',
        ]);
    }

    public function PurchaseOrderPdf($id)
    {
        $purchaseOrder = PurchaseOrderC::with(['supplierLink', 'detailLines.productLink'])->findOrFail($id);
        $detailLines = $purchaseOrder->detailLines->sortBy('id')->values()->map(function ($line) {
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
        $logoBase64 = 'data:image/png;base64,'
            .base64_encode(file_get_contents(public_path('logotipos/erp4u.png')));
        $pdf = Pdf::loadView(
            'backend.purchaseOrder.purchaseOrderC_pdf',
            compact('purchaseOrder', 'detailLines', 'taxSummary', 'logoBase64')
        )
            ->setPaper('a4', 'portrait');

        return $pdf->stream('encomenda-fornecedor-'.$purchaseOrder->pONumber.'.pdf');
    }
    // os outros métodos entram aqui, nos slides seguintes
}
