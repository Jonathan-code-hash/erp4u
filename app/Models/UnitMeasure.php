<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UnitMeasure extends Model
{
    protected $table = 'UnitMeasure';

    protected $fillable = ['unit', 'created_by', 'updated_by'];
}
