<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Appliance;

class TempAppliance extends Model
{
    use HasFactory;
    protected $table ='appliances';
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
