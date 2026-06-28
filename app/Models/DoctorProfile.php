<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorProfile extends Model
{
    protected $primaryKey = 'id_doctor';

    protected $fillable = [
        'id_user',
        'specialization',
        'experience_years',
        'clinic_address',
        'rating',
        'bio',
        'str_document',
        'ktp_document',
        'verification_status',
        'consultation_fee',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function schedules()
    {
        return $this->hasMany(DoctorSchedule::class, 'id_doctor', 'id_doctor');
    }
}
