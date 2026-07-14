<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Bimbingan;
use App\Models\Logbook;
use App\Models\PengajuanPkl;
use App\Models\Nilai;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return view('dosen.dashboard', [
                'totalMahasiswa' => 0,
                'menungguBimbingan' => 0,
                'menungguLogbook' => 0,
                'belumDinilai' => 0,
                'recentBimbingans' => collect([])
            ]);
        }

        // Statistik
        $totalMahasiswa = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->count();

        $menungguBimbingan = Bimbingan::where('dosen_id', $dosen->id)
            ->where('status', 'menunggu')
            ->count();

        $mahasiswaIds = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->pluck('mahasiswa_id');

        $menungguLogbook = Logbook::whereIn('mahasiswa_id', $mahasiswaIds)
            ->where('status', 'menunggu')
            ->count();

        // Hitung mahasiswa bimbingan yang belum dinilai
        $sudahDinilai = Nilai::where('dosen_id', $dosen->id)->pluck('mahasiswa_id');
        $belumDinilai = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->whereNotIn('mahasiswa_id', $sudahDinilai)
            ->count();

        // Aktivitas terbaru
        $recentBimbingans = Bimbingan::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->where('status', 'menunggu')
            ->latest('tanggal_pengajuan')
            ->take(5)
            ->get();

        return view('dosen.dashboard', compact(
            'totalMahasiswa',
            'menungguBimbingan',
            'menungguLogbook',
            'belumDinilai',
            'recentBimbingans'
        ));
    }
}
