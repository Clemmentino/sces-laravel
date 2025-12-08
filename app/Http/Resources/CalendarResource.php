<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CalendarResource extends JsonResource
{
    public static $wrap = false;

    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $daysMap = [
            'Sun' => 0,
            'Mon' => 1,
            'Tue' => 2,
            'Wed' => 3,
            'Thu' => 4,
            'Fri' => 5,
            'Sat' => 6,
        ];

        $colorCode = '#248a38ff';
        if($this->room->building->building_Name === 'IC Building'){
            $colorCode = '#65007bff';
        }
        elseif($this->room->building->building_Name === 'Academic Building'){
            $colorCode= '#248a38ff';
        }elseif($this->room->building->building_Name === 'NTED Building'){
            $colorCode= '#007dcbff';
        }elseif($this->room->building->building_Name === 'ILLEG Building'){
            $colorCode= '#550000';
        }

        return [
            'id' => $this->schedule_ID,
            'title' => $this->course_Code,
            'room' => $this->room->room_Name ?? 'Unknown Room',
            'room_id' => $this->room->room_ID,
            'building' =>$this->room->building->building_Name,
            'building_id' => $this->room->building->building_ID,
            'instructor' => $this->instructor_Name,
            'daysOfWeek' => collect($this->days_of_week)->map(function ($day) use ($daysMap) {
                return $daysMap[$day] ?? null;
            })->filter(function ($value) {
                return $value !== null;
            })->all(),
            'startTime' => $this->start_time,
            'endTime' => $this->end_time,

            'startRecur' => $this->semester_start,
            'endRecur' => $this->semester_end,


            'backgroundColor' => $colorCode,
            'borderColor' => $colorCode,
            'textColor' => '#ffffff',
        ];
    }
}
