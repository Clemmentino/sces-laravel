<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $table = 'reports';
    protected $primaryKey = 'report_ID';

    protected $fillable = [
        'issue_Title',
        'issue_Description',
        'image_path',
        'category',
        'model',
        'room_ID',
        'user_ID',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_ID', 'id');
    }

    public function building()
    {
        return $this->hasOneThrough(Building::class, Rooms::class, 'room_ID', 'building_ID', 'room_ID', 'building_ID');
    }

    public function room()
    {
        return $this->belongsTo(Rooms::class, 'room_ID', 'room_ID');
    }
}
