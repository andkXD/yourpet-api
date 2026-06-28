<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use Illuminate\Http\Request;

class DoctorScheduleController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_doctor' => 'required|exists:doctor_profiles,id_doctor',
            'schedule_date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'required',
        ]);

        $schedule = DoctorSchedule::create([
            'id_doctor' => $request->id_doctor,
            'schedule_date' => $request->schedule_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'is_available' => 1,
        ]);

        return response()->json([
            'message' => 'Jadwal berhasil ditambahkan',
            'schedule' => $schedule,
        ], 201);
    }

    public function getByDoctor($id_doctor)
    {
        $schedules = DoctorSchedule::where('id_doctor', $id_doctor)
                        ->where('is_available', 1)
                        ->get();
        return response()->json($schedules);
    }
}