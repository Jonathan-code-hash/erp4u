<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $table = 'Supplier';

    protected $fillable = ['code', 'name', 'address1', 'address2', 'town',
        'postalCode', 'nif', 'created_by', 'updated_by'];

    public function postalCodeLink()
    {
        return $this->belongsTo(PostalCode::class, 'postalCode', 'postalCode');
    }
}
