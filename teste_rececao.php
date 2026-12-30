<?php

use App\Models\GoodsReceiptC;
use App\Models\GoodsReceiptD;
use App\Models\Product;
use App\Models\PurchaseOrderC;
use App\Models\PurchaseOrderD;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

function receber(int $pONumber, string $productCode, float $qtd): string
{
    try {
        DB::transaction(function () use ($pONumber, $productCode, $qtd) {
            $d = PurchaseOrderD::where('pONumber', $pONumber)->where('productCode', $productCode)
                ->lockForUpdate()->firstOrFail();
            if ($d->deliveryQuantity + $qtd > $d->quantity) {
                throw ValidationException::withMessages(['qtd' => 'Mais do que o encomendado.']);
            }
            $numero = ((int) GoodsReceiptC::lockForUpdate()->max('grNumber')) + 1;
            GoodsReceiptC::create([
                'grNumber' => $numero,
                'supplierCode' => PurchaseOrderC::where('pONumber', $pONumber)->value('supplierCode'),
                'grDate' => now()->toDateString(),
                'deliveryNote' => 'GT '.$numero,
            ]);
            GoodsReceiptD::create(['grNumber' => $numero, 'poLineId' => $d->id, 'quantity' => $qtd]);
            $d->increment('deliveryQuantity', $qtd);
            Product::where('code', $productCode)->increment('quantity', $qtd);
        });

        return 'recebido '.$qtd;
    } catch (ValidationException $e) {
        return 'recusado: '.$e->getMessage();
    }
}
echo receber(1, '5602222222222', 4).PHP_EOL;
echo receber(1, '5602222222222', 7).PHP_EOL;
echo 'na linha da encomenda: '.(float) PurchaseOrderD::where('pONumber', 1)
    ->where('productCode', '5602222222222')->value('deliveryQuantity').PHP_EOL;
echo 'stock do Arroz: '.(float) Product::where('code', '5602222222222')->value('quantity').PHP_EOL;
