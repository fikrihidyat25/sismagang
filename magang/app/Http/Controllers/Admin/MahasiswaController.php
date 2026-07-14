<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswas = Mahasiswa::with('user')->latest()->paginate(10);
        return view('admin.mahasiswa.index', compact('mahasiswas'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim'          => 'required|unique:mahasiswas',
            'nama_lengkap' => 'required|string|max:255',
            'prodi'        => 'required|string|max:255',
            'password'     => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->nama_lengkap,
            'username' => $request->nim,
            'password' => Hash::make($request->password),
            'role'     => 'mahasiswa',
        ]);

        Mahasiswa::create([
            'user_id'      => $user->id,
            'nim'          => $request->nim,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi'        => $request->prodi,
        ]);

        return redirect()->route('admin.mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nim'          => 'required|unique:mahasiswas,nim,' . $mahasiswa->id,
            'nama_lengkap' => 'required|string|max:255',
            'prodi'        => 'required|string|max:255',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        $mahasiswa->update([
            'nim'          => $request->nim,
            'nama_lengkap' => $request->nama_lengkap,
            'prodi'        => $request->prodi,
        ]);

        $mahasiswa->user->update([
            'name'     => $request->nama_lengkap,
            'username' => $request->nim,
        ]);

        if ($request->filled('password')) {
            $mahasiswa->user->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        // Cascade delete user (akan hapus mahasiswa juga karena onDelete cascade)
        $mahasiswa->user->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
