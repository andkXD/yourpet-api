<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\DoctorProfile;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'doctor') {
            $doctorProfile = DoctorProfile::where('id_user', $user->id)->first();
            if (!$doctorProfile) {
                return response()->json([]);
            }
            $consultations = Consultation::where('id_doctor', $doctorProfile->id_doctor)
                                ->with(['pet', 'user'])
                                ->orderByDesc('schedule_datetime')
                                ->get();
            return response()->json($consultations);
        }

        $consultations = Consultation::where('id_user', $user->id)
                            ->with(['pet', 'doctor.user'])
                            ->orderByDesc('schedule_datetime')
                            ->get();
        return response()->json($consultations);
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_pet'            => 'required|exists:pets,id_pet',
            'id_doctor'         => 'required|exists:doctor_profiles,id_doctor',
            'schedule_datetime' => 'required|date',
        ]);

        $consultation = Consultation::create([
            'id_pet'            => $request->id_pet,
            'id_user'           => $request->user()->id,
            'id_doctor'         => $request->id_doctor,
            'schedule_datetime' => $request->schedule_datetime,
            'notes'             => $request->notes,
            'status'            => 'pending',
        ]);

        return response()->json([
            'message'      => 'Konsultasi berhasil dibuat',
            'consultation' => $consultation,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $consultation = Consultation::where('id_consultation', $id)
                            ->where('id_user', $request->user()->id)
                            ->with(['pet', 'doctor'])
                            ->firstOrFail();
        return response()->json($consultation);
    }

    public function update(Request $request, $id)
    {
        $consultation = Consultation::where('id_consultation', $id)->firstOrFail();
        $consultation->update($request->all());

        return response()->json([
            'message'      => 'Konsultasi berhasil diupdate',
            'consultation' => $consultation,
        ]);
    }

    public function destroy($id)
    {
        $consultation = Consultation::where('id_consultation', $id)->firstOrFail();
        $consultation->delete();

        return response()->json([
            'message' => 'Konsultasi berhasil dihapus',
        ]);
    }
}
