<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CheckinLog extends Model
{
    use HasFactory;

    protected $fillable = ['participant_id', 'station_id', 'scanned_by'];

    public function participant()
    {
        return $this->belongsTo(Participant::class);
    }

    public function station()
    {
        return $this->belongsTo(Station::class);
    }
}
