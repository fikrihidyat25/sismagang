<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\Bimbingan;
use Illuminate\Http\Request;

class BimbinganController extends Controller
{
    public function index()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        $bimbingans = Bimbingan::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->where('status', 'menunggu')
            ->latest()
            ->paginate(10);

        return view('dosen.bimbingan.index', compact('bimbingans'));
    }

    public function riwayat()
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen) {
            return redirect()->route('dashboard')->with('error', 'Data dosen tidak ditemukan.');
        }

        $bimbingans = Bimbingan::with('mahasiswa')
            ->where('dosen_id', $dosen->id)
            ->where('status', '!=', 'menunggu')
            ->latest()
            ->paginate(10);

        return view('dosen.bimbingan.riwayat', compact('bimbingans'));
    }

    public function update(Request $request, Bimbingan $bimbingan)
    {
        $dosen = auth()->user()->dosen;
        
        if (!$dosen || $bimbingan->dosen_id !== $dosen->id) {
            return redirect()->route('dosen.bimbingan.index')->with('error', 'Anda tidak memiliki akses.');
        }

        $request->validate([
            'status' => 'required|in:disetujui,direvisi',
            'catatan_dosen' => 'nullable|string'
        ]);

        $bimbingan->update([
            'status' => $request->status,
            'catatan_dosen' => $request->catatan_dosen
        ]);

        return redirect()->back()->with('success', 'Status bimbingan berhasil diperbarui.');
    }
}
