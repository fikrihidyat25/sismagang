<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\Logbook;
use App\Models\PengajuanPkl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        // Cek apakah punya pengajuan disetujui
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->first();

        $logbooks = collect();
        if ($pengajuanAktif) {
            $logbooks = Logbook::where('mahasiswa_id', $mahasiswa->id)->latest('tanggal')->get();
        }

        return view('mahasiswa.logbook.index', compact('pengajuanAktif', 'logbooks'));
    }

    public function create()
    {
        $mahasiswa = Auth::user()->mahasiswa;
        $pengajuanAktif = PengajuanPkl::where('mahasiswa_id', $mahasiswa->id)
            ->where('status', 'disetujui')
            ->firstOrFail();

        return view('mahasiswa.logbook.create');
    }

    public function store(Request $request)
    {
        $mahasiswa = Auth::user()->mahasiswa;
        
        $request->validate([
            'tanggal'          => 'required|date',
            'kegiatan'         => 'required|string',
            'foto_dokumentasi' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $pathFoto = null;
        if ($request->hasFile('foto_dokumentasi')) {
            $pathFoto = $request->file('foto_dokumentasi')->store('logbook', 'public');
        }

        Logbook::create([
            'mahasiswa_id'     => $mahasiswa->id,
            'tanggal'          => $request->tanggal,
            'kegiatan'         => $request->kegiatan,
            'foto_dokumentasi' => $pathFoto,
            'status'           => 'menunggu', // Default status untuk diverifikasi dosen
        ]);

        return redirect()->route('mahasiswa.logbook.index')
            ->with('success', 'Logbook berhasil ditambahkan.');
    }
}
