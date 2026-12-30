<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $table = 'Country';

    protected $fillable =
        ['isoCode', 'name',
            'created_by',
            'updated_by'];
}
