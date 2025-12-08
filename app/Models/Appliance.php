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
        'model',  
        'category',
        'rated_watt',
        'status',
        'controlled_by',
        'automation_enabled',
        
    ];

    protected $casts = [
        'last_turned_on_at' => 'datetime',
    ];

    // protected static function boot()
    // {
    //     parent::boot();

    //     static::deleting(function ($appliance) {
    //         // Delete all related usage logs when an appliance is deleted
    //         $appliance->usageLogs()->delete();
    //     });
    // }

    public function roomRelation()
    {
        return $this->belongsTo(Rooms::class, 'room_ID', 'room_ID');
    }
    public function building()
    {
        return $this->hasOneThrough(Building::class, Rooms::class, 'room_ID', 'building_ID', 'room_ID', 'building_ID');
    }

    public function usageLogs()
    {
        return $this->hasMany(ApplianceUsageLog::class, 'appliance_ID', 'appliance_ID');
    }
}
