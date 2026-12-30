<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderD extends Model
{
    protected $table = 'PurchaseOrderD';

    protected $fillable = ['pONumber', 'pODateDelivery', 'productCode', 'productFamily',
        'productUnit', 'taxRateCode', 'taxRate', 'quantity', 'deliveryQuantity', 'unitPrice',
        'status', 'created_by', 'updated_by'];

    public function productLink()
    {
        return $this->belongsTo(Product::class, 'productCode', 'code');
    }
}
