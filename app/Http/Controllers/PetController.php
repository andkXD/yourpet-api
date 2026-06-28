<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index(Request $request)
    {
        $pets = Pet::where('id_user', $request->user()->id)->get();
        return response()->json($pets);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'type'  => 'nullable|string|max:50',
            'breed' => 'nullable|string|max:100',
        ]);

        $pet = Pet::create([
            'id_user'    => $request->user()->id,
            'name'       => $request->name,
            'type'       => $request->type,
            'breed'      => $request->breed,
            'gender'     => $request->gender,
            'birth_date' => $request->birth_date,
            'weight'     => $request->weight,
            'photo'      => $request->photo,
        ]);

        return response()->json([
            'message' => 'Hewan berhasil ditambahkan',
            'pet'     => $pet,
        ], 201);
    }

    public function show(Request $request, $id)
    {
        $pet = Pet::where('id_pet', $id)
                  ->where('id_user', $request->user()->id)
                  ->firstOrFail();
        return response()->json($pet);
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::where('id_pet', $id)
                  ->where('id_user', $request->user()->id)
                  ->firstOrFail();

        $pet->update($request->all());

        return response()->json([
            'message' => 'Data hewan berhasil diupdate',
            'pet'     => $pet,
        ]);
    }

    public function destroy(Request $request, $id)
    {
        $pet = Pet::where('id_pet', $id)
                  ->where('id_user', $request->user()->id)
                  ->firstOrFail();
        $pet->delete();

        return response()->json([
            'message' => 'Hewan berhasil dihapus',
        ]);
    }

    public function uploadPhoto(Request $request, $id)
{
    $request->validate([
        'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
    ]);
    
    $pet = Pet::where('id_pet', $id)
        ->where('id_user', $request->user()->id)
        ->firstOrFail();
    
    // Hapus foto lama jika ada
    if ($pet->photo) {
        Storage::delete('public/' . $pet->photo);
    }
    
    // Simpan foto baru
    $path = $request->file('photo')->store('pets', 'public');
    $pet->photo = $path;
    $pet->save();
    
    return response()->json([
        'message' => 'Foto berhasil diupload',
        'photo_url' => Storage::url($path),
    ]);
}
}