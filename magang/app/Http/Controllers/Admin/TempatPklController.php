<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TempatPkl;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TempatPklController extends Controller
{
    public function index()
    {
        $tempatPkls = TempatPkl::latest()->paginate(10);
        return view('admin.tempat-pkl.index', compact('tempatPkls'));
    }

    public function create()
    {
        return view('admin.tempat-pkl.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'alamat'        => 'required|string',
        ]);

        TempatPkl::create($request->only('nama_instansi', 'alamat'));

        return redirect()->route('admin.tempat-pkl.index')
            ->with('success', 'Data tempat PKL berhasil ditambahkan.');
    }

    public function edit(TempatPkl $tempatPkl)
    {
        return view('admin.tempat-pkl.edit', compact('tempatPkl'));
    }

    public function update(Request $request, TempatPkl $tempatPkl)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'alamat'        => 'required|string',
        ]);

        $tempatPkl->update($request->only('nama_instansi', 'alamat'));

        return redirect()->route('admin.tempat-pkl.index')
            ->with('success', 'Data tempat PKL berhasil diperbarui.');
    }

    public function destroy(TempatPkl $tempatPkl)
    {
        $tempatPkl->delete();

        return redirect()->route('admin.tempat-pkl.index')
            ->with('success', 'Data tempat PKL berhasil dihapus.');
    }
}
