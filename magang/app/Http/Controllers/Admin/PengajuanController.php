<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PengajuanPkl;
use App\Models\Dosen;
use Illuminate\Http\Request;

class PengajuanController extends Controller
{
    public function index()
    {
        $pengajuans = PengajuanPkl::with(['mahasiswa', 'tempatPkl', 'dosen'])->latest()->paginate(10);
        return view('admin.pengajuan-pkl.index', compact('pengajuans'));
    }

    public function edit(PengajuanPkl $pengajuan)
    {
        $dosens = Dosen::all();
        return view('admin.pengajuan-pkl.edit', compact('pengajuan', 'dosens'));
    }

    public function update(Request $request, PengajuanPkl $pengajuan)
    {
        $request->validate([
            'status'        => 'required|in:menunggu,disetujui,ditolak',
            'dosen_id'      => 'required_if:status,disetujui|nullable|exists:dosens,id',
            'catatan_admin' => 'nullable|string',
        ]);

        $pengajuan->update([
            'status'        => $request->status,
            'dosen_id'      => $request->status === 'disetujui' ? $request->dosen_id : null,
            'catatan_admin' => $request->catatan_admin,
        ]);

        return redirect()->route('admin.pengajuan.index')
            ->with('success', 'Status pengajuan PKL berhasil diperbarui.');
    }
}
