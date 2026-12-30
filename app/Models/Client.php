<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Client extends Model
{
    protected $table = 'Client';

    protected $fillable = [
        'code',
        'name',
        'address1',
        'address2',
        'town',
        'postalCode',
        'nif',
        'email',
        'phone',
        'status',
        'created_by',
        'updated_by',
    ];

    public function postalCodeLink(): BelongsTo
    {
        return $this->belongsTo(PostalCode::class, 'postalCode', 'postalCode');
    }
}
