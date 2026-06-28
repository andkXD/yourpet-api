<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $primaryKey = 'id_consultation';

    protected $fillable = [
        'id_pet',
        'id_user',
        'id_doctor',
        'schedule_datetime',
        'status',
        'notes',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'id_pet', 'id_pet');
    }

    public function doctor()
    {
        return $this->belongsTo(DoctorProfile::class, 'id_doctor', 'id_doctor');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }
}

