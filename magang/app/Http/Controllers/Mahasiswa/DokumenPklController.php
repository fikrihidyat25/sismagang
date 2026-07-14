<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class DokumenPklController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->first();

        return view('mahasiswa.dokumen-pkl.index', compact('pengajuanAktif'));
    }

    public function update(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        $request->validate([
            'surat_balasan' => 'nullable|file|mimes:pdf|max:2048',
            'laporan_akhir' => 'nullable|file|mimes:pdf|max:5120',
        ]);

        if ($request->hasFile('surat_balasan')) {
            if ($pengajuanAktif->surat_balasan_path) {
                Storage::delete($pengajuanAktif->surat_balasan_path);
            }
            $pengajuanAktif->surat_balasan_path = $request->file('surat_balasan')->store('dokumen_pkl/surat_balasan', 'public');
        }

        if ($request->hasFile('laporan_akhir')) {
            if ($pengajuanAktif->laporan_akhir_path) {
                Storage::delete($pengajuanAktif->laporan_akhir_path);
            }
            $pengajuanAktif->laporan_akhir_path = $request->file('laporan_akhir')->store('dokumen_pkl/laporan_akhir', 'public');
        }

        $pengajuanAktif->save();

        return redirect()->route('mahasiswa.dokumen.index')
            ->with('success', 'Dokumen berhasil diunggah.');
    }
}
