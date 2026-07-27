<?php

namespace App\Http\Controllers;

use App\Models\Kamar;
use App\Models\Penyewa;
use App\Models\TransaksiSewa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransaksiSewaController extends Controller
{
    public function index()
    {
        $transaksis = TransaksiSewa::with(['penyewa', 'kamar'])->orderBy('tanggal_masuk', 'desc')->get();
        return view('transaksi_sewa.index', compact('transaksis'));
    }

    public function create()
    {
        $penyewas = Penyewa::orderBy('nama', 'asc')->get();
        // Hanya kamar yang berstatus Kosong
        $kamars = Kamar::where('status', 'Kosong')->get();
        
        return view('transaksi_sewa.create', compact('penyewas', 'kamars'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_penyewa' => 'required|exists:penyewa,id_penyewa',
            'id_kamar' => 'required|exists:kamar,id_kamar',
            'tanggal_masuk' => 'required|date',
            'harga_sewa' => 'required|numeric'
        ]);

        DB::transaction(function () use ($request) {
            TransaksiSewa::create([
                'id_penyewa' => $request->id_penyewa,
                'id_kamar' => $request->id_kamar,
                'tanggal_masuk' => $request->tanggal_masuk,
                'harga_sewa' => $request->harga_sewa,
                'status' => 'Aktif'
            ]);

            // Update status kamar menjadi Terisi (DIMATIKAN UNTUK TEST TRIGGER)
            // $kamar = Kamar::findOrFail($request->id_kamar);
            // $kamar->update(['status' => 'Terisi']);
        });

        return redirect()->route('transaksi-sewa.index')->with('success', 'Transaksi sewa berhasil dibuat. Status kamar otomatis menjadi Terisi.');
    }

    public function show($id)
    {
        $transaksi = TransaksiSewa::with(['penyewa', 'kamar', 'pembayaran'])->findOrFail($id);
        return view('transaksi_sewa.show', compact('transaksi'));
    }

    public function markAsDone($id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = TransaksiSewa::findOrFail($id);
            $transaksi->update([
                'status' => 'Selesai',
                'tanggal_keluar' => date('Y-m-d')
            ]);

            // Update status kamar kembali menjadi Kosong (DIMATIKAN UNTUK TEST TRIGGER)
            // $kamar = Kamar::findOrFail($transaksi->id_kamar);
            // $kamar->update(['status' => 'Kosong']);
        });

        return redirect()->route('transaksi-sewa.index')->with('success', 'Transaksi telah diselesaikan. Status kamar kembali Kosong.');
    }

    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $transaksi = TransaksiSewa::with('pembayaran')->findOrFail($id);

            // Hapus semua pembayaran terkait terlebih dahulu
            $transaksi->pembayaran()->delete();

            // Jika transaksi masih Aktif, kembalikan status kamar ke Kosong
            if ($transaksi->status === 'Aktif') {
                $kamar = Kamar::findOrFail($transaksi->id_kamar);
                $kamar->update(['status' => 'Kosong']);
            }

            $transaksi->delete();
        });

        return redirect()->route('transaksi-sewa.index')->with('success', 'Transaksi sewa berhasil dihapus.');
    }
}
