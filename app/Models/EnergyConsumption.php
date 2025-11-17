<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnergyConsumption extends Model
{
    protected $table = 'energy_consumption';

    protected $fillable = [
        'date',
        'hour',
        'kwh'
    ];

    protected $casts = [
        'date' => 'date',
        'hour' => 'integer',
        'kwh' => 'decimal:2'
    ];
}
