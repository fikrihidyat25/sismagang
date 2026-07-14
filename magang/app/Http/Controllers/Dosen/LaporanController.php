<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\LaporanPkl;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;

        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        // Ambil mahasiswa yang dibimbing dosen ini
        $mahasiswaIds = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->pluck('mahasiswa_id');

        $laporans = LaporanPkl::with('mahasiswa')
            ->whereIn('mahasiswa_id', $mahasiswaIds)
            ->where('status', 'diajukan')
            ->latest()
            ->paginate(10);

        return view('dosen.laporan.index', compact('laporans'));
    }

    public function update(Request $request, LaporanPkl $laporan)
    {
        $dosen = auth()->user()->dosen;

        // Verifikasi bahwa laporan ini milik mahasiswa bimbingannya
        $isMyStudent = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('mahasiswa_id', $laporan->mahasiswa_id)
            ->where('status', 'disetujui')
            ->exists();

        if (!$dosen || !$isMyStudent) {
            return redirect()->route('dosen.laporan.index')->with('error', 'Anda tidak memiliki akses.');
        }

        $request->validate([
            'status'        => 'required|in:disetujui,revisi',
            'catatan_dosen' => 'nullable|string',
        ]);

        $laporan->update([
            'status'        => $request->status,
            'catatan_dosen' => $request->catatan_dosen,
        ]);

        $statusText = $request->status === 'disetujui' ? 'disetujui' : 'diminta revisi';

        return redirect()->back()->with('success', "Laporan berhasil {$statusText}.");
    }
}
