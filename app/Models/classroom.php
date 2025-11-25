<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class classroom extends Model
{
    use HasFactory;

    protected $table = 'classrooms';
    protected $primaryKey = 'classroom_ID';
    protected $fillable = [
        'building_ID',
        'floor',
        'room_Num',
    ];
    public function buildingRelation(){
        return $this->belongsTo(Building::class,'building_ID','building_ID');
    }
}
