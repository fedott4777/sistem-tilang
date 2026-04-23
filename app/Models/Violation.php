<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Violation extends Model
{
    protected $fillable = [
    'nama_pelanggar',
    'no_polisi',
    'jenis_pelanggaran',
    'tanggal_kejadian',
    'lokasi',
    'denda',
    'status',
    'foto_bukti',
    // hapus: 'user_id', 'nik', 'jenis_kendaraan', 'keterangan'
];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}