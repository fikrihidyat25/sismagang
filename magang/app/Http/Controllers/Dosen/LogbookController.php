<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;

class LogbookController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        // Ambil mahasiswa yang bimbingan sama dosen ini
        $mahasiswaIds = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('status', 'disetujui')
            ->pluck('mahasiswa_id');

        $logbooks = Logbook::with('mahasiswa')
            ->whereIn('mahasiswa_id', $mahasiswaIds)
            ->where('status', 'menunggu') // Atau semua status? Kita tampilkan semua saja
            ->latest('tanggal')
            ->paginate(10);

        return view('dosen.logbook.index', compact('logbooks'));
    }

    public function update(Request $request, Logbook $logbook)
    {
        $dosen = auth()->user()->dosen;
        
        // Verifikasi bahwa logbook ini punya mahasiswa bimbingannya
        $isMyStudent = PengajuanPkl::where('dosen_id', $dosen->id)
            ->where('mahasiswa_id', $logbook->mahasiswa_id)
            ->where('status', 'disetujui')
            ->exists();

        if (!$dosen || !$isMyStudent) {
            return redirect()->route('dosen.logbook.index')->with('error', 'Anda tidak memiliki akses.');
        }

        $request->validate([
            'status' => 'required|in:disetujui,ditolak'
        ]);

        $logbook->update([
            'status' => $request->status
        ]);

        return redirect()->back()->with('success', 'Status logbook berhasil diperbarui.');
    }
}
