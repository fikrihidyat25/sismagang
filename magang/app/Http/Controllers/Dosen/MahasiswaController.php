<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        // Get students assigned to this dosen via PengajuanPkl
        $pengajuans = PengajuanPkl::with(['mahasiswa', 'tempatPkl'])
            ->where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->latest()
            ->paginate(10);

        return view('dosen.mahasiswa.index', compact('pengajuans'));
    }
}
