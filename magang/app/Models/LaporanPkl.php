<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LaporanPkl extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'pengajuan_pkl_id',
        'judul',
        'file_path',
        'status',
        'catatan_dosen',
        'versi',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function pengajuanPkl()
    {
        return $this->belongsTo(PengajuanPkl::class);
    }
}
