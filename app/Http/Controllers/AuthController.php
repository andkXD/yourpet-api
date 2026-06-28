<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DoctorProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $rules = [
            'full_name' => 'required|string|max:100',
            'email'     => 'required|email|unique:users,email',
            'password'  => 'required|min:6',
            'role'      => 'required|in:user,doctor,admin',
        ];

        if ($request->role === 'doctor') {
            $rules['specialization'] = 'required|string|max:100';
            $rules['str_document']   = 'required|file|max:5120';
            $rules['ktp_document']   = 'required|file|max:5120';
        }

        $request->validate($rules);

        $user = User::create([
            'name'     => $request->full_name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'role'     => $request->role,
        ]);

        if ($request->role === 'doctor') {
            $strPath = $request->file('str_document')->store('doctor_documents', 'public');
            $ktpPath = $request->file('ktp_document')->store('doctor_documents', 'public');

            DoctorProfile::create([
                'id_user'              => $user->id,
                'specialization'       => $request->specialization,
                'str_document'         => $strPath,
                'ktp_document'         => $ktpPath,
                'verification_status'  => 'pending',
            ]);
        }

        $token = $user->createToken('yourpet')->plainTextToken;

        return response()->json([
            'message' => 'Register berhasil',
            'token'   => $token,
            'user'    => $user,
        ], 201);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        $token = $user->createToken('yourpet')->plainTextToken;

        return response()->json([
            'message' => 'Login berhasil',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    /**
     * Login / auto-register pakai akun Google.
     * Flutter kirim id_token hasil dari Google Sign-In, lalu kita verifikasi
     * langsung ke endpoint resmi Google (tokeninfo) tanpa perlu SDK tambahan.
     */
    public function loginWithGoogle(Request $request)
    {
        $request->validate([
            'id_token' => 'required|string',
        ]);

        $response = Http::get('https://oauth2.googleapis.com/tokeninfo', [
            'id_token' => $request->id_token,
        ]);

        if (!$response->successful()) {
            throw ValidationException::withMessages([
                'id_token' => ['Token Google tidak valid atau sudah expired.'],
            ]);
        }

        $payload = $response->json();

        $expectedAudience = config('services.google.web_client_id');
        if ($expectedAudience && ($payload['aud'] ?? null) !== $expectedAudience) {
            throw ValidationException::withMessages([
                'id_token' => ['Token Google tidak cocok dengan aplikasi ini.'],
            ]);
        }

        $email = $payload['email'] ?? null;
        if (!$email) {
            throw ValidationException::withMessages([
                'id_token' => ['Tidak ada email pada akun Google ini.'],
            ]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            $user = User::create([
                'name'              => $payload['name'] ?? $email,
                'email'             => $email,
                'password'          => Str::random(24), // user ini login lewat Google, password gak dipakai
                'role'              => 'user',
                'email_verified_at' => now(),
            ]);
        }

        $token = $user->createToken('yourpet')->plainTextToken;

        return response()->json([
            'message' => 'Login Google berhasil',
            'token'   => $token,
            'user'    => $user,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'message' => 'Logout berhasil',
        ]);
    }

    public function profile(Request $request)
    {
        $user = $request->user();
        if ($user->role === 'doctor') {
            $user->load('doctorProfile');
        }
        return response()->json($user);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name'  => 'sometimes|required|string|max:100',
            'phone' => 'sometimes|nullable|string|max:30',
            'password' => 'sometimes|nullable|min:6',
        ]);

        if ($request->filled('name')) {
            $user->name = $request->name;
        }
        if ($request->has('phone')) {
            $user->phone = $request->phone;
        }
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return response()->json([
            'message' => 'Profil berhasil diupdate',
            'user'    => $user,
        ]);
    }
}