<?php

namespace App\Http\Controllers;

use App\Models\AlatKesehatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AlatKesehatanController extends Controller
{
    public function index()
    {
        $data = AlatKesehatan::all();
        return view('alat.index', compact('data'));
    }

    public function create()
    {
        return view('alat.create');
    }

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

        AlatKesehatan::create([
            'nama_barang' => $request->nama_barang,
            'merek_barang' => $request->merek_barang,
            'foto' => $foto
        ]);

        return redirect()->route('alat.index')
            ->with('success', 'Data berhasil ditambahkan');
    }

    // ================= EDIT =================
    public function edit($id)
    {
        $data = AlatKesehatan::findOrFail($id);
        return view('alat.edit', compact('data'));
    }

    // ================= UPDATE =================
    public function update(Request $request, $id)
    {
        $data = AlatKesehatan::findOrFail($id);

        $request->validate([
            'nama_barang' => 'required',
            'merek_barang' => 'required',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        if ($request->hasFile('foto')) {
            if ($data->foto) {
                Storage::disk('public')->delete($data->foto);
            }
            $data->foto = $request->file('foto')->store('foto_alat', 'public');
        }

        $data->nama_barang = $request->nama_barang;
        $data->merek_barang = $request->merek_barang;
        $data->save();

        return redirect()->route('alat.index')
            ->with('success', 'Data berhasil diupdate');
    }

    // ================= DELETE =================
    public function destroy($id)
    {
        $data = AlatKesehatan::findOrFail($id);

        if ($data->foto) {
            Storage::disk('public')->delete($data->foto);
        }

        $data->delete();

        return redirect()->route('alat.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
