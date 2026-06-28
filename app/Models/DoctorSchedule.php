<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSchedule extends Model
{
    protected $primaryKey = 'id_schedule';

    protected $fillable = [
        'id_doctor',
        'schedule_date',
        'start_time',
        'end_time',
        'is_available',
    ];

    public function doctor()
    {
        return $this->belongsTo(DoctorProfile::class, 'id_doctor', 'id_doctor');
    }
}