<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Station extends Model
{
    use HasFactory;

    protected $fillable = [
        'station_code', 'fac_id', 'name', 'category',
        'description', 'location', 'schedule_info', 'is_highlight'
    ];

    // เชื่อมกลับไปยังคณะ (Faculty)
    public function faculty()
    {
        return $this->belongsTo(Faculty::class, 'fac_id', 'fac_id');
    }

    // ประวัติการสแกนในฐานนี้
    public function checkinLogs()
    {
        return $this->hasMany(CheckinLog::class);
    }
}
