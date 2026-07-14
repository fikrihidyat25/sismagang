<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->first();

        $nilai = Nilai::where('mahasiswa_id', $mahasiswa->id)->first();

        return view('mahasiswa.nilai.index', compact('pengajuanAktif', 'nilai'));
    }
}
