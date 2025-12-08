<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;

    protected $table = 'room_schedules';
    protected $primaryKey = 'schedule_ID';
    protected $fillable = [
        'room_ID',
        'course_Code',
        'instructor_Name',
        'days_of_week',
        'start_time',
        'end_time',
        'semester_start',
        'semester_end',
    ];

    
    protected $casts = [
        'days_of_week' => 'array',
    ];
    public function room()
    {
        return $this->belongsTo(Rooms::class, 'room_ID', 'room_ID');
    }

    
}
