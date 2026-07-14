<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Nilai;

class NilaiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $nilais = Nilai::with(['mahasiswa', 'dosen'])
            ->when($search, function ($query, $search) {
                return $query->whereHas('mahasiswa', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('dosen', function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%");
                });
            })
            ->paginate(15);

        return view('admin.nilai.index', compact('nilais', 'search'));
    }
}
