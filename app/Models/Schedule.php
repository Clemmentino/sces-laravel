<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    use HasFactory;
    protected $table = 'classroom_schedule';
    protected $primaryKey = 'schedule_ID';
    protected $fillable = ['building','room_Num','course_Code','instructor_Name','day_of_week','start_time','end_time'];
    
}
