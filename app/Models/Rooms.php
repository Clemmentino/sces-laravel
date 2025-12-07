<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Rooms extends Model
{
    use HasFactory;

    protected $table = 'rooms';
    protected $primaryKey = 'room_ID';
    protected $fillable = [
        'building_ID',
        'room_Name',
        'room_Num',
        'floor',
    ];
    public function building()
    {
        return $this->belongsTo(Building::class, 'building_ID', 'building_ID');
    }

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::deleting(function ($room) {
    //         // Delete all related appliances when a room is deleted
    //         $room->appliances()->delete();
    //     });
    // }

    public function appliances()
    {
        return $this->hasMany(Appliance::class, 'room_ID', 'room_ID');
    }
}
