<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderC extends Model
{
    protected $table = 'PurchaseOrderC';

    protected $fillable = ['pONumber', 'supplierCode', 'pODate', 'pOObservation',
        'financialDiscount', 'totalNet', 'totalTax', 'totalGross', 'status',
        'created_by', 'updated_by'];

    public function supplierLink()
    {
        return $this->belongsTo(Supplier::class, 'supplierCode', 'code');
    }

    public function detailLines()
    {
        return $this->hasMany(PurchaseOrderD::class, 'pONumber', 'pONumber');
    }
}
