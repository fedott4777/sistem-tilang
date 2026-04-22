<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    protected $fillable = [
        'user_id', 'nama_pelanggar', 'nik', 'no_polisi',
        'jenis_kendaraan', 'jenis_pelanggaran', 'tanggal_kejadian',
        'lokasi', 'foto_bukti', 'denda', 'status', 'keterangan'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}