<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ApplianceUsageLog extends Model
{
    use HasFactory;
    protected $table = 'appliance_usage_logs';
    protected $primaryKey = 'usage_ID';
    protected $fillable = [
        'appliance_ID',
        'start_time',
        'end_time',
        'duration',
        'energy_consumed_wh',
        'snapshot_appliance_Model'
    ];

    protected $casts = [
        'start_time' => 'datetime',
        'end_time' => 'datetime',
    ];

    public function appliance()
    {
        return $this->belongsTo(Appliance::class, 'appliance_ID', 'appliance_ID');
    }
}
