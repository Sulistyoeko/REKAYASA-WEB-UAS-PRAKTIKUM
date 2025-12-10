<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Guru;

class GuruController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'nidn' => 'required|unique:gurus,nidn',
            'nama' => 'required|string',
            'mapel' => 'nullable|string'
        ]);

        $guru = Guru::create($data);

        return response()->json([
            'success' => true,
            'data' => $guru
        ]);
    }

    public function read()
    {
        return response()->json([
            'success' => true,
            'data' => Guru::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $data = $request->validate([
            'nidn' => 'sometimes|unique:gurus,nidn,' . $id,
            'nama' => 'sometimes|string',
            'mapel' => 'nullable|string'
        ]);

        $guru->update($data);

        return response()->json([
            'success' => true,
            'data' => $guru
        ]);
    }

    public function delete($id)
    {
        $guru = Guru::findOrFail($id);
        $guru->delete();

        return response()->json([
            'success' => true,
            'message' => 'Guru berhasil dihapus'
        ]);
    }
}
