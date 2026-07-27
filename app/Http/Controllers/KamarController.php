<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KamarController extends Controller
{
    public function index()
    {
        $kamars = Kamar::where('id_user', Auth::user()->id_user)->get();
        return view('kamar.index', compact('kamars'));
    }

    public function create()
    {
        $fasilitas = \App\Models\Fasilitas::all();
        return view('kamar.create', compact('fasilitas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar',
            'harga' => 'required|numeric',
            'ukuran' => 'nullable|string|max:20',
            'status' => 'required|in:Kosong,Terisi',
            'deskripsi' => 'nullable|string'
        ]);

        $kamar = Kamar::create([
            'id_user' => Auth::user()->id_user,
            'nomor_kamar' => $request->nomor_kamar,
            'harga' => $request->harga,
            'ukuran' => $request->ukuran,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi
        ]);

        if ($request->has('fasilitas')) {
            $kamar->fasilitas()->attach($request->fasilitas);
        }

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kamar = Kamar::where('id_user', Auth::user()->id_user)->findOrFail($id);
        $fasilitas = \App\Models\Fasilitas::all();
        return view('kamar.edit', compact('kamar', 'fasilitas'));
    }

    public function update(Request $request, $id)
    {
        $kamar = Kamar::where('id_user', Auth::user()->id_user)->findOrFail($id);

        $request->validate([
            'nomor_kamar' => 'required|string|max:10|unique:kamar,nomor_kamar,' . $id . ',id_kamar',
            'harga' => 'required|numeric',
            'ukuran' => 'nullable|string|max:20',
            'status' => 'required|in:Kosong,Terisi',
            'deskripsi' => 'nullable|string'
        ]);

        $kamar->update([
            'nomor_kamar' => $request->nomor_kamar,
            'harga' => $request->harga,
            'ukuran' => $request->ukuran,
            'status' => $request->status,
            'deskripsi' => $request->deskripsi
        ]);

        if ($request->has('fasilitas')) {
            $kamar->fasilitas()->sync($request->fasilitas);
        } else {
            $kamar->fasilitas()->detach();
        }

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil diupdate.');
    }

    public function destroy($id)
    {
        $kamar = Kamar::where('id_user', Auth::user()->id_user)->findOrFail($id);

        // Cek apakah kamar masih memiliki riwayat transaksi sewa (DIMATIKAN UNTUK TEST TRIGGER)
        // if ($kamar->transaksiSewa()->exists()) {
        //     return redirect()->route('kamar.index')
        //         ->with('error', 'Kamar tidak dapat dihapus karena masih memiliki riwayat transaksi sewa.');
        // }

        // Hapus relasi fasilitas terlebih dahulu
        $kamar->fasilitas()->detach();
        $kamar->delete();

        return redirect()->route('kamar.index')->with('success', 'Kamar berhasil dihapus.');
    }
}
