<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPkl extends Model
{
    protected $fillable = [
        'mahasiswa_id',
        'tempat_pkl_id',
        'dosen_id',
        'status',
        'catatan_admin',
        'surat_balasan_path',
        'laporan_akhir_path',
    ];

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function tempatPkl()
    {
        return $this->belongsTo(TempatPkl::class);
    }

    public function dosen()
    {
        return $this->belongsTo(Dosen::class);
    }
}
