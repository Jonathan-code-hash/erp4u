<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    protected $table = 'Family';

    protected $fillable = ['family', 'created_by', 'updated_by'];
}
