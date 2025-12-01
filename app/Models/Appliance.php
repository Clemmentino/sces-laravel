<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appliance extends Model
{
    use HasFactory;
    protected $table ='appliances';
    protected $fillable = [
        'room_ID',
        'appliance',
        'category',
        'rated_watt',
        'status',
    ];
}
