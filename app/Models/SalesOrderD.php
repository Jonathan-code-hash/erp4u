<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesOrderD extends Model
{
    protected $table = 'SalesOrderD';

    protected $fillable = [
        'sONumber',
        'productCode',
        'productFamily',
        'productUnit',
        'taxRateCode',
        'taxRate',
        'quantity',
        'unitPrice',
        'status',
        'created_by',
        'updated_by',
    ];

    public function productLink(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'productCode', 'code');
    }
}
