<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    protected $fillable = [
        'id_brand',
        'name',
        'description',
        'cc',
        'price',
        'min_dp',
        'pict',
    ];
}
