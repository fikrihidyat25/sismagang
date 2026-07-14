<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Logbook;

class LogbookController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $logbooks = Logbook::with('mahasiswa')
            ->when($search, function ($query, $search) {
                return $query->whereHas('mahasiswa', function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%");
                });
            })
            ->orderBy('tanggal', 'desc')
            ->paginate(15);

        return view('admin.logbook.index', compact('logbooks', 'search'));
    }
}
