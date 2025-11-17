<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appliance extends Model
{
    protected $fillable = [
        'name',
        'category',
        'kwh_per_unit',
        'quantity',
        'is_active'
    ];

    protected $casts = [
        'kwh_per_unit' => 'decimal:2',
        'quantity' => 'integer',
        'is_active' => 'boolean'
    ];
}
