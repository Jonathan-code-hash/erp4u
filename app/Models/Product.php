<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $table = 'Product';

    protected $fillable = ['code', 'description', 'image', 'family', 'unit',
        'taxRateCode', 'quantity', 'salePrice', 'status', 'created_by', 'updated_by'];

    public function codeRateLink()
    {
        return $this->belongsTo(TaxRate::class, 'taxRateCode', 'taxRateCode');
    }
}
