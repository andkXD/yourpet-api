<?php

namespace App\Http\Controllers;

use App\Models\DoctorProfile;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = DoctorProfile::with('user')->get();
        return response()->json($doctors);
    }

    public function show($id)
    {
        $doctor = DoctorProfile::with(['user', 'schedules'])
                    ->where('id_doctor', $id)
                    ->firstOrFail();
        return response()->json($doctor);
    }

    public function store(Request $request)
    {
        $request->validate([
            'specialization'   => 'required|string|max:100',
            'consultation_fee' => 'required|numeric',
        ]);

        $doctor = DoctorProfile::create([
            'id_user'          => $request->user()->id,
            'specialization'   => $request->specialization,
            'experience_years' => $request->experience_years,
            'clinic_address'   => $request->clinic_address,
            'bio'              => $request->bio,
            'consultation_fee' => $request->consultation_fee,
        ]);

        return response()->json([
            'message' => 'Profil dokter berhasil dibuat',
            'doctor'  => $doctor,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $doctor = DoctorProfile::where('id_doctor', $id)->firstOrFail();
        $doctor->update($request->all());

        return response()->json([
            'message' => 'Profil dokter berhasil diupdate',
            'doctor'  => $doctor,
        ]);
    }

    public function destroy($id)
    {
        $doctor = DoctorProfile::where('id_doctor', $id)->firstOrFail();
        $doctor->delete();

        return response()->json([
            'message' => 'Profil dokter berhasil dihapus',
        ]);
    }
}