<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::with('user')->latest()->paginate(10);
        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn'         => 'required|unique:dosens',
            'nama_lengkap' => 'required|string|max:255',
            'password'     => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name'     => $request->nama_lengkap,
            'username' => $request->nidn,
            'password' => Hash::make($request->password),
            'role'     => 'dosen',
        ]);

        Dosen::create([
            'user_id'      => $user->id,
            'nidn'         => $request->nidn,
            'nama_lengkap' => $request->nama_lengkap,
        ]);

        return redirect()->route('admin.dosen.index')->with('success', 'Dosen berhasil ditambahkan.');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'nidn'         => 'required|unique:dosens,nidn,' . $dosen->id,
            'nama_lengkap' => 'required|string|max:255',
            'password'     => 'nullable|string|min:8|confirmed',
        ]);

        $dosen->user->update([
            'name'     => $request->nama_lengkap,
            'username' => $request->nidn,
        ]);

        if ($request->filled('password')) {
            $dosen->user->update(['password' => Hash::make($request->password)]);
        }

        $dosen->update([
            'nidn'         => $request->nidn,
            'nama_lengkap' => $request->nama_lengkap,
        ]);

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->user->delete();

        return redirect()->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}
