<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Bimbingan;

class BimbinganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $bimbingans = Bimbingan::with(['mahasiswa', 'dosen'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('mahasiswa', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('dosen', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal_pengajuan', 'desc')
            ->paginate(15);

        return view('admin.bimbingan.index', compact('bimbingans', 'search'));
    }
}
