<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceiptC extends Model
{
    protected $table = 'GoodsReceiptC';

    protected $fillable = ['grNumber', 'supplierCode', 'grDate', 'deliveryNote', 'created_by'];
}
