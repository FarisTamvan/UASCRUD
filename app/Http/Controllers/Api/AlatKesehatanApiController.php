<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AlatKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatKesehatanApiController extends Controller
{
    // GET ALL
    public function index()
    {
        return response()->json([
            'status' => true,
            'data' => AlatKesehatan::all()
        ]);
    }

    // GET BY ID
    public function show($id)
    {
        return response()->json([
            'status' => true,
            'data' => AlatKesehatan::findOrFail($id)
        ]);
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required',
            'merek_barang' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $foto = null;
        if ($request->hasFile('foto')) {
            $foto = $request->file('foto')->store('foto_alat', 'public');
        }

        $data = AlatKesehatan::create([
            'nama_barang' => $request->nama_barang,
            'merek_barang' => $request->merek_barang,
            'foto' => $foto
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil ditambahkan',
            'data' => $data
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $data = AlatKesehatan::findOrFail($id);

        if ($request->hasFile('foto')) {
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }
            $data->foto = $request->file('foto')->store('foto_alat', 'public');
        }

        $data->update([
            'nama_barang' => $request->nama_barang,
            'merek_barang' => $request->merek_barang
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil diupdate',
            'data' => $data
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $data = AlatKesehatan::findOrFail($id);

        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }

        $data->delete();

        return response()->json([
            'status' => true,
            'message' => 'Data berhasil dihapus'
        ]);
    }
}
