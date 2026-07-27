<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TransaksiSewa;
use App\Models\Pembayaran;

class ExportController extends Controller
{
    public function exportLaporan()
    {
        $fileName = 'laporan_kos_' . date('Y-m-d') . '.csv';

        // Ambil semua data transaksi sewa beserta relasi
        $transaksis = TransaksiSewa::with(['penyewa', 'kamar', 'pembayaran'])->get();

        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function () use ($transaksis) {
            $file = fopen('php://output', 'w');

            // BOM untuk UTF-8 agar karakter Indonesia terbaca dengan benar di Excel
            fputs($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // =============================================
            // SHEET 1 (SECTION): DATA TRANSAKSI SEWA
            // =============================================
            fputcsv($file, ['=== DATA TRANSAKSI SEWA ==='], ';');
            fputcsv($file, [
                'Tahun',
                'ID Sewa',
                'Nama Penyewa',
                'NIK',
                'No. Kamar',
                'Tanggal Masuk',
                'Tanggal Keluar',
                'Harga Sewa (Rp)',
                'Status Sewa',
                'Total Dibayar (Rp)',
                'Sisa Tagihan (Rp)',
            ], ';');

            foreach ($transaksis as $t) {
                $tahun = $t->tanggal_masuk ? date('Y', strtotime($t->tanggal_masuk)) : '-';
                $namaPenyewa = $t->penyewa ? $t->penyewa->nama : '-';
                $nik = $t->penyewa ? $t->penyewa->nik : '-';
                $noKamar = $t->kamar ? $t->kamar->nomor_kamar : '-';
                $tanggalKeluar = $t->tanggal_keluar ?? '-';

                // Hitung total pembayaran
                $totalBayar = $t->pembayaran->where('status', 'Lunas')->sum('nominal');
                $sisaTagihan = max(0, $t->harga_sewa - $totalBayar);

                fputcsv($file, [
                    $tahun,
                    $t->id_sewa,
                    $namaPenyewa,
                    $nik,
                    $noKamar,
                    $t->tanggal_masuk,
                    $tanggalKeluar,
                    $t->harga_sewa,
                    $t->status,
                    $totalBayar,
                    $sisaTagihan,
                ], ';');
            }

            // Baris kosong sebagai pemisah antar section
            fputcsv($file, [], ';');
            fputcsv($file, [], ';');

            // =============================================
            // SHEET 2 (SECTION): DATA PEMBAYARAN
            // =============================================
            fputcsv($file, ['=== DATA PEMBAYARAN ==='], ';');
            fputcsv($file, [
                'Tahun',
                'ID Pembayaran',
                'ID Sewa',
                'Nama Penyewa',
                'No. Kamar',
                'Tanggal Bayar',
                'Nominal (Rp)',
                'Metode Pembayaran',
                'Status Pembayaran',
            ], ';');

            // Ambil semua pembayaran beserta relasi transaksi -> penyewa & kamar
            $pembayarans = Pembayaran::with(['transaksiSewa.penyewa', 'transaksiSewa.kamar'])->get();

            foreach ($pembayarans as $p) {
                $tahun = $p->tanggal_bayar ? date('Y', strtotime($p->tanggal_bayar)) : '-';
                $namaPenyewa = optional(optional($p->transaksiSewa)->penyewa)->nama ?? '-';
                $noKamar = optional(optional($p->transaksiSewa)->kamar)->nomor_kamar ?? '-';

                fputcsv($file, [
                    $tahun,
                    $p->id_pembayaran,
                    $p->id_sewa,
                    $namaPenyewa,
                    $noKamar,
                    $p->tanggal_bayar,
                    $p->nominal,
                    $p->metode,
                    $p->status,
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
