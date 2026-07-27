<?php

namespace App\Http\Controllers;

use App\Models\Pembayaran;
use App\Models\TransaksiSewa;
use Illuminate\Http\Request;

class PembayaranController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'id_sewa' => 'required|exists:transaksi_sewa,id_sewa',
            'tanggal_bayar' => 'required|date',
            'nominal' => 'required|numeric',
            'metode' => 'required|in:Cash,Transfer',
            'bukti_pembayaran' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('bukti_pembayaran');
        $data['status'] = 'Lunas'; // Default status jika diinput oleh admin

        if ($request->hasFile('bukti_pembayaran')) {
            $path = $request->file('bukti_pembayaran')->store('bukti', 'public');
            $data['bukti_pembayaran'] = $path;
        }

        Pembayaran::create($data);

        return redirect()->route('pembayaran.index')->with('success', 'Pembayaran berhasil dicatat.');
    }

    public function destroy($id)
    {
        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->delete();

        return back()->with('success', 'Data pembayaran berhasil dihapus.');
    }

    public function index()
    {
        $payments = Pembayaran::with('transaksiSewa')->orderByDesc('tanggal_bayar')->get();
        return view('pembayaran.index', compact('payments'));
    }

    public function create()
    {
        $sewaOptions = TransaksiSewa::with('penyewa', 'kamar')->get();
        return view('pembayaran.create', compact('sewaOptions'));
    }

}
