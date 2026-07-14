<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('mahasiswa.bimbingan.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">Bimbingan PKL</a>
            <svg class="w-4 h-4 text-gray-400 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Pengajuan Bimbingan Baru</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <div class="p-6 md:p-8">
                <form action="{{ route('mahasiswa.bimbingan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="mb-6 bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800/30 flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div>
                            <span class="block text-sm font-semibold text-blue-900 dark:text-blue-400 mb-1">Dosen Pembimbing Anda:</span>
                            <span class="block text-sm text-blue-800 dark:text-blue-300">{{ $pengajuanAktif->dosen->nama_lengkap }}</span>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div>
                            <label for="tanggal_pengajuan" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal Pengajuan Bimbingan <span class="text-red-500">*</span></label>
                            <input type="date" id="tanggal_pengajuan" name="tanggal_pengajuan" value="{{ old('tanggal_pengajuan', date('Y-m-d')) }}" required class="w-full border border-gray-300 dark:border-gray-700 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon dark:bg-gray-900 dark:text-gray-100">
                            @error('tanggal_pengajuan')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="file_draft" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">File Draft Laporan <span class="text-red-500">*</span></label>
                            <input type="file" id="file_draft" name="file_draft" accept=".pdf" required class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-gray-50 dark:file:bg-gray-800 file:text-gray-700 dark:file:text-gray-300 hover:file:bg-gray-100 dark:hover:file:bg-gray-700 transition-colors border border-gray-300 dark:border-gray-700 rounded-md">
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Hanya menerima format PDF. Ukuran maksimal 5MB.</p>
                            @error('file_draft')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-6 mt-6 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('mahasiswa.bimbingan.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-lg hover:bg-red-900 transition-colors shadow-sm inline-flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            Ajukan Draft Laporan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
