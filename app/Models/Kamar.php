<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $primaryKey = 'id_kamar';
    public $timestamps = false;

    protected $fillable = [
        'id_user',
        'nomor_kamar',
        'harga',
        'ukuran',
        'status',
        'deskripsi'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user', 'id_user');
    }

    public function fasilitas()
    {
        return $this->belongsToMany(Fasilitas::class, 'kamar_fasilitas', 'id_kamar', 'id_fasilitas');
    }

    public function transaksiSewa()
    {
        return $this->hasMany(TransaksiSewa::class, 'id_kamar', 'id_kamar');
    }
}
