<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CatatanInsiden extends Model
{
    protected $table = 'catatan_insiden';
    protected $primaryKey = 'id_insiden';
    public $timestamps = false;

    protected $fillable = [
        'id_kamar',
        'id_penyewa',
        'tanggal',
        'deskripsi',
        'status'
    ];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function penyewa()
    {
        return $this->belongsTo(Penyewa::class, 'id_penyewa', 'id_penyewa');
    }
}
