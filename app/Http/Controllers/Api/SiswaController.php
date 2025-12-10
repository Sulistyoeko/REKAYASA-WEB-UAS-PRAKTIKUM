<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Siswa;

class SiswaController extends Controller
{
    public function create(Request $req)
    {
        $data = $req->validate([
            'nis' => 'required|unique:siswas,nis',
            'nama' => 'required|string',
            'umur' => 'nullable|integer',
            'kelas_id' => 'nullable|exists:kelas,id'
        ]);

        $siswa = Siswa::create($data);
        return response()->json(['success' => true, 'data' => $siswa], 201);
    }

    public function read()
    {
        $siswas = Siswa::with('kelas')->get();
        return response()->json(['success' => true, 'data' => $siswas]);
    }

    public function update(Request $req, $id)
    {
        $siswa = Siswa::findOrFail($id);
        $data = $req->validate([
            'nis' => 'sometimes|unique:siswas,nis,' . $siswa->id,
            'nama' => 'sometimes|string',
            'umur' => 'nullable|integer',
            'kelas_id' => 'nullable|exists:kelas,id'
        ]);
        $siswa->update($data);
        return response()->json(['success' => true, 'data' => $siswa]);
    }

    public function delete($id)
    {
        $siswa = Siswa::findOrFail($id);
        $siswa->delete();
        return response()->json(['success' => true, 'message' => 'Siswa dihapus']);
    }
}
