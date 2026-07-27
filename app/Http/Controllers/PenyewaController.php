<?php

namespace App\Http\Controllers;

use App\Models\Penyewa;
use App\Models\TransaksiSewa;
use Illuminate\Http\Request;

class PenyewaController extends Controller
{
    public function index()
    {
        $penyewas = Penyewa::all();
        return view('penyewa.index', compact('penyewas'));
    }

    public function create()
    {
        return view('penyewa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => 'required|string|size:16|unique:penyewa,nik',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('foto_ktp');

        if ($request->hasFile('foto_ktp')) {
            $path = $request->file('foto_ktp')->store('ktp', 'public');
            $data['foto_ktp'] = $path;
        }

        Penyewa::create($data);

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $penyewa = Penyewa::findOrFail($id);
        return view('penyewa.edit', compact('penyewa'));
    }

    public function update(Request $request, $id)
    {
        $penyewa = Penyewa::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:100',
            'nik' => 'required|string|size:16|unique:penyewa,nik,' . $id . ',id_penyewa',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|string',
            'foto_ktp' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('foto_ktp');

        if ($request->hasFile('foto_ktp')) {
            $path = $request->file('foto_ktp')->store('ktp', 'public');
            $data['foto_ktp'] = $path;
        }

        $penyewa->update($data);

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil diupdate.');
    }

    public function destroy($id)
    {
        $penyewa = Penyewa::findOrFail($id);

        // Cek apakah penyewa masih memiliki data transaksi sewa
        if ($penyewa->transaksiSewa()->exists()) {
            return redirect()->route('penyewa.index')
                ->with('error', 'Penyewa tidak dapat dihapus karena masih memiliki data transaksi sewa.');
        }

        $penyewa->delete();

        return redirect()->route('penyewa.index')->with('success', 'Data penyewa berhasil dihapus.');
    }
}
