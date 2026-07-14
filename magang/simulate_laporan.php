<?php

use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\TempatPkl;
use App\Models\PengajuanPkl;
use App\Models\LaporanPkl;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

echo "Memulai Simulasi Fitur Laporan PKL...\n";
echo "=======================================\n\n";

// 1. Setup Data Dummy jika belum ada
$dosenUser = User::firstOrCreate(
    ['username' => 'dosen_simulasi'],
    [
        'name' => 'Dosen Simulasi',
        'role' => 'dosen',
        'password' => Hash::make('password123')
    ]
);

$dosen = Dosen::firstOrCreate(
    ['user_id' => $dosenUser->id],
    [
        'nidn' => '999999999',
        'nama_lengkap' => 'Dr. Dosen Simulasi, S.Kom., M.Kom.'
    ]
);

$mahasiswaUser = User::firstOrCreate(
    ['username' => 'mhs_simulasi'],
    [
        'name' => 'Mahasiswa Simulasi',
        'role' => 'mahasiswa',
        'password' => Hash::make('password123')
    ]
);

$mahasiswa = Mahasiswa::firstOrCreate(
    ['user_id' => $mahasiswaUser->id],
    [
        'nim' => '111111111',
        'nama_lengkap' => 'Mahasiswa Simulasi',
        'prodi' => 'S1 Ilmu Komputer'
    ]
);

$tempat = TempatPkl::firstOrCreate(
    ['nama_instansi' => 'PT Simulasi Teknologi'],
    [
        'alamat' => 'Jl. Simulasi No. 1',
        'kontak' => '081234567890',
        'pembimbing_instansi' => 'Bapak Simulasi'
    ]
);

// Pastikan ada pengajuan PKL yang disetujui
$pengajuan = PengajuanPkl::firstOrCreate(
    ['mahasiswa_id' => $mahasiswa->id],
    [
        'tempat_pkl_id' => $tempat->id,
        'dosen_id' => $dosen->id,
        'status' => 'disetujui'
    ]
);

if ($pengajuan->status !== 'disetujui') {
    $pengajuan->update(['status' => 'disetujui', 'dosen_id' => $dosen->id]);
}

echo "✅ Data Mahasiswa, Dosen, dan Pengajuan PKL Disetujui siap.\n\n";

// Bersihkan laporan simulasi sebelumnya jika ada
LaporanPkl::where('mahasiswa_id', $mahasiswa->id)->delete();

// Buat dummy PDF
Storage::disk('public')->put('laporan_pkl/dummy_v1.pdf', 'Isi laporan versi 1');
Storage::disk('public')->put('laporan_pkl/dummy_v2.pdf', 'Isi laporan versi 2');

echo "--- STEP 1: Mahasiswa Upload Laporan ---\n";
$laporan = LaporanPkl::create([
    'mahasiswa_id' => $mahasiswa->id,
    'pengajuan_pkl_id' => $pengajuan->id,
    'judul' => 'Laporan PKL di PT Simulasi Teknologi',
    'file_path' => 'laporan_pkl/dummy_v1.pdf',
    'status' => 'diajukan',
    'versi' => 1
]);
echo "✅ Mahasiswa mengunggah laporan.\n";
echo "   Status saat ini: {$laporan->status}\n";
echo "   Versi saat ini: v{$laporan->versi}\n\n";

echo "--- STEP 2: Dosen Review Laporan (Minta Revisi) ---\n";
$laporan->update([
    'status' => 'revisi',
    'catatan_dosen' => 'Tolong perbaiki bab 3 bagian implementasi, dan tambahkan diagram alir.'
]);
echo "✅ Dosen mereview dan meminta revisi.\n";
echo "   Status saat ini: {$laporan->status}\n";
echo "   Catatan Dosen: {$laporan->catatan_dosen}\n\n";


echo "--- STEP 3: Mahasiswa Upload Ulang Laporan ---\n";
$laporan->update([
    'file_path' => 'laporan_pkl/dummy_v2.pdf',
    'status' => 'diajukan',
    'catatan_dosen' => null,
    'versi' => $laporan->versi + 1
]);
echo "✅ Mahasiswa mengunggah ulang laporan hasil revisi.\n";
echo "   Status saat ini: {$laporan->status}\n";
echo "   Versi saat ini: v{$laporan->versi}\n";
echo "   Catatan Dosen: " . ($laporan->catatan_dosen ?? 'Kosong') . "\n\n";


echo "--- STEP 4: Dosen Review Ulang (Setujui) ---\n";
$laporan->update([
    'status' => 'disetujui',
    'catatan_dosen' => 'Bagus, revisi sudah sesuai. Laporan disetujui.'
]);
echo "✅ Dosen mereview ulang dan menyetujui.\n";
echo "   Status saat ini: {$laporan->status}\n";
echo "   Catatan Dosen: {$laporan->catatan_dosen}\n\n";

echo "=======================================\n";
echo "🎉 SIMULASI SELESAI 🎉\n";
echo "Anda dapat login menggunakan:\n";
echo "- Mahasiswa: username 'mhs_simulasi', password 'password123'\n";
echo "- Dosen: username 'dosen_simulasi', password 'password123'\n";
