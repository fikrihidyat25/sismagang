<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'user_id',
        'nim',
        'nama_lengkap',
        'prodi',
    ];

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pengajuanPkls()
    {
        return $this->hasMany(PengajuanPkl::class);
    }

    public function logbooks()
    {
        return $this->hasMany(Logbook::class);
    }

    public function bimbingans()
    {
        return $this->hasMany(Bimbingan::class);
    }

    public function nilai()
    {
        return $this->hasOne(Nilai::class);
    }

    public function laporanPkls()
    {
        return $this->hasMany(LaporanPkl::class);
    }
}
