<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.pengajuan.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">Verifikasi Pengajuan</a>
            <svg class="w-4 h-4 text-gray-400 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Detail Pengajuan</h2>
        </div>
    </x-slot>

    <div class="max-w-3xl">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <div class="p-6 md:p-8">
                <div class="mb-6">
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Informasi Pengajuan</h3>
                    <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-gray-500 dark:text-gray-400 block">Mahasiswa</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->mahasiswa->nama_lengkap }} ({{ $pengajuan->mahasiswa->nim }})</span>
                        </div>
                        <div>
                            <span class="text-gray-500 dark:text-gray-400 block">Program Studi</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->mahasiswa->prodi }}</span>
                        </div>
                        <div class="md:col-span-2">
                            <span class="text-gray-500 dark:text-gray-400 block">Tempat PKL Tujuan</span>
                            <span class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->tempatPkl->nama_instansi }}</span>
                            <span class="text-gray-600 dark:text-gray-400 block mt-1">{{ $pengajuan->tempatPkl->alamat }}</span>
                        </div>
                        @if($pengajuan->surat_balasan_path)
                        <div class="md:col-span-2 mt-2">
                            <a href="{{ Storage::url($pengajuan->surat_balasan_path) }}" target="_blank" class="inline-flex items-center text-undhari-maroon hover:text-red-700 text-sm font-medium">
                                <svg class="w-4 h-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" /></svg>
                                Lihat Surat Balasan Instansi
                            </a>
                        </div>
                        @endif
                    </div>
                </div>

                <hr class="border-gray-200 dark:border-gray-700 mb-6">

                <form action="{{ route('admin.pengajuan.update', $pengajuan) }}" method="POST" x-data="{ status: '{{ old('status', $pengajuan->status) }}' }">
                    @csrf
                    @method('PUT')

                    <div class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Keputusan <span class="text-red-500">*</span></label>
                            <div class="flex items-center gap-4">
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="disetujui" x-model="status" class="text-undhari-maroon focus:ring-undhari-maroon dark:bg-gray-900 dark:border-gray-600">
                                    <span class="text-sm text-gray-900 dark:text-gray-200">Setujui</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="ditolak" x-model="status" class="text-red-600 focus:ring-red-600 dark:bg-gray-900 dark:border-gray-600">
                                    <span class="text-sm text-gray-900 dark:text-gray-200">Tolak/Revisi</span>
                                </label>
                                <label class="flex items-center gap-2 cursor-pointer">
                                    <input type="radio" name="status" value="menunggu" x-model="status" class="text-yellow-600 focus:ring-yellow-600 dark:bg-gray-900 dark:border-gray-600">
                                    <span class="text-sm text-gray-900 dark:text-gray-200">Menunggu</span>
                                </label>
                            </div>
                            @error('status')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div x-show="status === 'disetujui'" style="display: none;">
                            <label for="dosen_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Pilih Dosen Pembimbing <span class="text-red-500">*</span></label>
                            <select id="dosen_id" name="dosen_id" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon">
                                <option value="">-- Pilih Dosen --</option>
                                @foreach($dosens as $dosen)
                                    <option value="{{ $dosen->id }}" {{ old('dosen_id', $pengajuan->dosen_id) == $dosen->id ? 'selected' : '' }}>
                                        {{ $dosen->nama_lengkap }} ({{ $dosen->nidn }})
                                    </option>
                                @endforeach
                            </select>
                            @error('dosen_id')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="catatan_admin" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Catatan Admin (Opsional)</label>
                            <textarea id="catatan_admin" name="catatan_admin" rows="3" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon" placeholder="Tambahkan catatan jika ditolak atau informasi tambahan...">{{ old('catatan_admin', $pengajuan->catatan_admin) }}</textarea>
                            @error('catatan_admin')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                        <a href="{{ route('admin.pengajuan.index') }}" class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-undhari-maroon transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-lg hover:bg-red-900 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-undhari-maroon transition-colors shadow-sm">
                            Simpan Keputusan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
