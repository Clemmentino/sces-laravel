<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Building extends Model
{
    use HasFactory;
    protected $table ='buildings';
    protected $primaryKey='building_ID';
    protected $fillable= ['building_Name','total_Floors','total_Rooms'];
    public function rooms()
    {
        return $this->hasMany(Rooms::class, 'building_ID', 'building_ID');
    }
}
