<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoodsReceiptD extends Model
{
    protected $table = 'GoodsReceiptD';

    protected $fillable = ['grNumber', 'poLineId', 'quantity'];
}
