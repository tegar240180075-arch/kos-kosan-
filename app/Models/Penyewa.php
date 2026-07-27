<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    protected $table = 'penyewa';
    protected $primaryKey = 'id_penyewa';
    public $timestamps = false;

    protected $fillable = [
        'nama',
        'nik',
        'jenis_kelamin',
        'no_hp',
        'email',
        'alamat',
        'foto_ktp'
    ];

    public function transaksiSewa()
    {
        return $this->hasMany(TransaksiSewa::class, 'id_penyewa', 'id_penyewa');
    }
}
