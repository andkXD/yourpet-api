<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Consultation;
use Illuminate\Http\Request;

class ChatMessageController extends Controller
{
    // Ambil semua pesan dalam suatu konsultasi
    public function index($consultationId)
    {
        $messages = ChatMessage::where('id_consultation', $consultationId)
                        ->with('sender')
                        ->orderBy('created_at', 'asc')
                        ->get();

        return response()->json($messages);
    }

    // Kirim pesan baru
    public function store(Request $request)
    {
        $request->validate([
            'id_consultation' => 'required|exists:consultations,id_consultation',
            'message' => 'required|string',
        ]);

        // Pastikan user yang mengirim adalah peserta konsultasi (pemilik pet atau dokter)
        $consultation = Consultation::findOrFail($request->id_consultation);
        if ($consultation->id_user != $request->user()->id && $consultation->id_doctor != $request->user()->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $message = ChatMessage::create([
            'id_consultation' => $request->id_consultation,
            'sender_id' => $request->user()->id,
            'message' => $request->message,
        ]);

        // Load relasi sender
        $message->load('sender');

        return response()->json([
            'message' => 'Pesan terkirim',
            'data' => $message,
        ], 201);
    }
}