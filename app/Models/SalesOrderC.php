<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalesOrderC extends Model
{
    protected $table = 'SalesOrderC';

    protected $fillable = [
        'sONumber',
        'clientCode',
        'sODate',
        'sOObservation',
        'financialDiscount',
        'totalNet',
        'totalTax',
        'totalGross',
        'status',
        'created_by',
        'updated_by',
    ];

    public function clientLink(): BelongsTo
    {
        return $this->belongsTo(Client::class, 'clientCode', 'code');
    }

    public function detailLines(): HasMany
    {
        return $this->hasMany(SalesOrderD::class, 'sONumber', 'sONumber');
    }
}
