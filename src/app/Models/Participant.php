<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Participant extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_code', 'participant_type', 'first_name', 'last_name',
        'phone', 'email', 'school_name', 'edu_id',
        'interested_fac_id', 'checked_in_at'
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
    ];

    // เชื่อมไปยังระดับการศึกษา
    public function education()
    {
        return $this->belongsTo(Education::class, 'edu_id', 'edu_id');
    }

    // เชื่อมไปยังคณะที่สนใจ
    public function interestedFaculty()
    {
        return $this->belongsTo(Faculty::class, 'interested_fac_id', 'fac_id');
    }

    // ประวัติการเก็บแต้มตามฐานต่างๆ
    public function checkinLogs()
    {
        return $this->hasMany(CheckinLog::class);
    }
}
