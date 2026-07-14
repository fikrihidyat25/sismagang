<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\LaporanPkl;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class LaporanController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->first();

        $laporans = LaporanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->latest()
            ->get();

        return view('mahasiswa.laporan.index', compact('pengajuanAktif', 'laporans'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        return view('mahasiswa.laporan.create');
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        $request->validate([
            'judul'   => 'required|string|max:255',
            'file'    => 'required|file|mimes:pdf|max:5120',
        ]);

        $filePath = $request->file('file')->store('laporan_pkl', 'public');

        LaporanPkl::create([
            'mahasiswa_id'     => $mahasiswa->id,
            'pengajuan_pkl_id' => $pengajuanAktif->id,
            'judul'            => $request->judul,
            'file_path'        => $filePath,
            'status'           => 'diajukan',
            'versi'            => 1,
        ]);

        return redirect()->route('mahasiswa.laporan.index')
            ->with('success', 'Laporan berhasil diunggah dan diajukan untuk review.');
    }

    public function reupload(LaporanPkl $laporan)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if ($laporan->mahasiswa_id !== $mahasiswa->id || $laporan->status !== 'revisi') {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('error', 'Anda tidak dapat mengupload ulang laporan ini.');
        }

        return view('mahasiswa.laporan.reupload', compact('laporan'));
    }

    public function updateFile(Request $request, LaporanPkl $laporan)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if ($laporan->mahasiswa_id !== $mahasiswa->id || $laporan->status !== 'revisi') {
            return redirect()->route('mahasiswa.laporan.index')
                ->with('error', 'Anda tidak dapat mengupload ulang laporan ini.');
        }

        $request->validate([
            'file' => 'required|file|mimes:pdf|max:5120',
        ]);

        // Hapus file lama
        if ($laporan->file_path) {
            Storage::disk('public')->delete($laporan->file_path);
        }

        $filePath = $request->file('file')->store('laporan_pkl', 'public');

        $laporan->update([
            'file_path'      => $filePath,
            'status'         => 'diajukan',
            'catatan_dosen'  => null,
            'versi'          => $laporan->versi + 1,
        ]);

        return redirect()->route('mahasiswa.laporan.index')
            ->with('success', 'Laporan berhasil diupload ulang (Versi ' . $laporan->versi . ').');
    }
}
