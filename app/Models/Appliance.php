<?php

namespace App\Models;

use App\Models\Building;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Appliance extends Model
{
    use HasFactory;
    protected $table ='appliances';
    protected $primaryKey = 'appliance_ID';
    protected $fillable = [
        'room_ID',
        'appliance',
        'category',
        'rated_watt',
        'status',
    ];

    protected $casts = [
        'last_turned_on_at' => 'datetime',
    ];
    public function roomRelation()
    {

        return $this->belongsTo(Rooms::class, 'room_ID', 'room_ID');
    }
    public function building()
    {
        return $this->hasOneThrough(Building::class, Rooms::class, 'room_ID', 'building_ID', 'room_ID', 'building_ID');
    }
}
