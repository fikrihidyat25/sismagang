<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TempatPkl extends Model
{
    protected $fillable = [
        'nama_instansi',
        'alamat',
    ];

    public function pengajuanPkls()
    {
        return $this->hasMany(PengajuanPkl::class);
    }
}
