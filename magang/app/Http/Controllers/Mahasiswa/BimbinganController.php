<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Bimbingan;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BimbinganController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->first();

        $bimbingans = collect();
        if ($pengajuanAktif && $pengajuanAktif->dosen_id) {
            $bimbingans = Bimbingan::where('mahasiswa_id', $mahasiswa->id)->latest('tanggal_pengajuan')->get();
        }

        return view('mahasiswa.bimbingan.index', compact('pengajuanAktif', 'bimbingans'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        if (!$pengajuanAktif->dosen_id) {
            return redirect()->route('mahasiswa.bimbingan.index')
                ->with('error', 'Dosen pembimbing belum ditetapkan.');
        }

        return view('mahasiswa.bimbingan.create', compact('pengajuanAktif'));
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();
        
        $request->validate([
            'tanggal_pengajuan' => 'required|date',
            'file_draft'        => 'required|file|mimes:pdf|max:5120',
        ]);

        $pathDraft = $request->file('file_draft')->store('bimbingan/draft', 'public');

        Bimbingan::create([
            'mahasiswa_id'      => $mahasiswa->id,
            'dosen_id'          => $pengajuanAktif->dosen_id,
            'tanggal_pengajuan' => $request->tanggal_pengajuan,
            'file_draft_path'   => $pathDraft,
            'status'            => 'menunggu',
        ]);

        return redirect()->route('mahasiswa.bimbingan.index')
            ->with('success', 'Draft laporan berhasil diajukan untuk bimbingan.');
    }
}
