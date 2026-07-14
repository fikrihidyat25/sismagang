<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Nilai;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        // Ambil mahasiswa bimbingan yang disetujui beserta relasi nilainya
        $pengajuans = PengajuanPkl::with(['mahasiswa.nilais'])
            ->where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->get();

        return view('dosen.nilai.index', compact('pengajuans', 'dosen'));
    }

    public function create($mahasiswaId)
    {
        $dosen = auth()->user()->dosen;
        
        // Verifikasi bahwa ini mahasiswa bimbingannya
        $pengajuan = PengajuanPkl::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->where('mahasiswa_id', $mahasiswaId)
            ->where('status', 'disetujui')
            ->firstOrFail();

        // Cek jika sudah dinilai
        $nilai = Nilai::where('mahasiswa_id', $mahasiswaId)
            ->where('dosen_id', $dosen->id)
            ->first();

        return view('dosen.nilai.create', compact('pengajuan', 'nilai'));
    }

    public function store(Request $request)
    {
        $dosen = auth()->user()->dosen;

        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'nilai_angka' => 'required|numeric|min:0|max:100',
            'nilai_huruf' => 'required|string|in:A,A-,B+,B,B-,C+,C,D,E'
        ]);

        // Verifikasi
        $isMyStudent = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('mahasiswa_id', $request->mahasiswa_id)
            ->where('status', 'disetujui')
            ->exists();

        if (!$isMyStudent) {
            return redirect()->route('dosen.nilai.index')->with('error', 'Akses ditolak.');
        }

        Nilai::updateOrCreate(
            [
                'mahasiswa_id' => $request->mahasiswa_id,
                'dosen_id' => $dosen->id
            ],
            [
                'nilai_angka' => $request->nilai_angka,
                'nilai_huruf' => $request->nilai_huruf
            ]
        );

        return redirect()->route('dosen.nilai.index')->with('success', 'Nilai berhasil disimpan.');
    }
}
