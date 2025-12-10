<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Kelas;

class KelasController extends Controller
{
    public function create(Request $request)
    {
        $data = $request->validate([
            'kode_kelas' => 'required|unique:kelas,kode_kelas',
            'nama_kelas' => 'required|string'
        ]);

        $kelas = Kelas::create($data);

        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }

    public function read()
    {
        return response()->json([
            'success' => true,
            'data' => Kelas::all()
        ]);
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $data = $request->validate([
            'kode_kelas' => 'sometimes|unique:kelas,kode_kelas,' . $id,
            'nama_kelas' => 'sometimes|string'
        ]);

        $kelas->update($data);

        return response()->json([
            'success' => true,
            'data' => $kelas
        ]);
    }

    public function delete($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return response()->json([
            'success' => true,
            'message' => 'Kelas berhasil dihapus'
        ]);
    }
}
