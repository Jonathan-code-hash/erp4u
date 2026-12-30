<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaxRate extends Model
{
    protected $table = 'TaxRate';

    protected $fillable = ['taxRateCode', 'descriptionTaxRate', 'taxRate', 'created_by', 'updated_by'];
}
