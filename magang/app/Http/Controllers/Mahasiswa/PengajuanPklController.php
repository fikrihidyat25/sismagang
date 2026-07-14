<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use App\Models\TempatPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengajuanPklController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)->latest()->first();
        
        return view('mahasiswa.pengajuan-pkl.index', compact('pengajuanAktif'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->first();

        // Jika sudah punya pengajuan yg menunggu/disetujui, tolak akses
        if ($pengajuanAktif) {
            return redirect()->route('mahasiswa.pengajuan.index')
                ->with('error', 'Kamu sudah memiliki pengajuan PKL aktif.');
        }

        $tempatPkls = TempatPkl::all();
        return view('mahasiswa.pengajuan-pkl.create', compact('tempatPkls'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        $request->validate([
            'tempat_pkl_id' => 'required|exists:tempat_pkls,id',
        ]);

        PengajuanPkl::create([
            'mahasiswa_id' => $mahasiswa->id,
            'tempat_pkl_id' => $request->tempat_pkl_id,
            'status' => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.pengajuan.index')
            ->with('success', 'Pengajuan tempat PKL berhasil dikirim.');
    }
}
