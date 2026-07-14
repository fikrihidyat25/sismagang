<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        $pengajuanAktif = null;
        if ($mahasiswa) {
            $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)->latest()->first();
        }

        return view('mahasiswa.dashboard', compact('pengajuanAktif'));
    }
}
