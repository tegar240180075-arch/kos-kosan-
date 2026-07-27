<?php

namespace App\Http\Controllers;

use App\Models\CatatanInsiden;
use App\Models\Kamar;
use App\Models\Penyewa;
use Illuminate\Http\Request;

class CatatanInsidenController extends Controller
{
    public function index()
    {
        $insidens = CatatanInsiden::with(['kamar', 'penyewa'])->orderBy('tanggal', 'desc')->get();
        return view('catatan_insiden.index', compact('insidens'));
    }

    public function create()
    {
        $kamars = Kamar::all();
        $penyewas = Penyewa::all();
        return view('catatan_insiden.create', compact('kamars', 'penyewas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'id_penyewa' => 'required|exists:penyewa,id_penyewa',
            'tanggal' => 'required|date',
            'deskripsi' => 'required|string',
        ]);

        CatatanInsiden::create([
            'id_kamar' => $request->id_kamar,
            'id_penyewa' => $request->id_penyewa,
            'tanggal' => $request->tanggal,
            'deskripsi' => $request->deskripsi,
            'status' => 'Diproses'
        ]);

        return redirect()->route('catatan-insiden.index')->with('success', 'Catatan insiden/komplain berhasil ditambahkan.');
    }

    public function selesaikan($id)
    {
        $insiden = CatatanInsiden::findOrFail($id);
        $insiden->update(['status' => 'Selesai']);

        return redirect()->route('catatan-insiden.index')->with('success', 'Status insiden/komplain berhasil diubah menjadi Selesai.');
    }

    public function destroy($id)
    {
        $insiden = CatatanInsiden::findOrFail($id);
        $insiden->delete();

        return redirect()->route('catatan-insiden.index')->with('success', 'Catatan insiden berhasil dihapus.');
    }
}
