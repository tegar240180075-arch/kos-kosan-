<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';
    protected $primaryKey = 'id_pembayaran';
    public $timestamps = false;

    protected $casts = [
        'tanggal_bayar' => 'date',
    ];

    protected $fillable = [
        'id_sewa',
        'tanggal_bayar',
        'nominal',
        'metode',
        'bukti_pembayaran',
        'status'
    ];

    public function transaksiSewa()
    {
        return $this->belongsTo(TransaksiSewa::class, 'id_sewa', 'id_sewa');
    }
}
