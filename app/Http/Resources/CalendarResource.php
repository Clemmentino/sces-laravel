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

        return [
            'title' => ($this->room->room_Name ?? 'Unknown Room') . ' - ' . $this->course_Code,
            'daysOfWeek' => collect($this->days_of_week)->map(function ($day) use ($daysMap) {
                return $daysMap[$day] ?? null;
            })->filter()->all(),
            'startTime' => $this->start_time,
            'endTime' => $this->end_time,
        ];
    }
}
