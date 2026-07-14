<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Upload Ulang Laporan</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('mahasiswa.laporan.index') }}" class="hover:text-undhari-maroon transition-colors">Laporan PKL</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <span class="text-gray-900 dark:text-gray-100 font-medium">Upload Ulang</span>
        </div>

        {{-- Catatan Revisi dari Dosen --}}
        @if($laporan->catatan_dosen)
            <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-xl p-5">
                <div class="flex items-start gap-3">
                    <div class="bg-red-100 dark:bg-red-900/30 p-2 rounded-lg text-red-600 dark:text-red-400 flex-shrink-0">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    </div>
                    <div>
                        <h4 class="font-bold text-red-800 dark:text-red-400 mb-1">Catatan Revisi dari Dosen</h4>
                        <p class="text-red-700 dark:text-red-300 text-sm">{{ $laporan->catatan_dosen }}</p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Info Laporan --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4">
                <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Detail Laporan</h3>
            </div>
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                        <span class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Judul</span>
                        <span class="font-medium text-gray-900 dark:text-white">{{ $laporan->judul }}</span>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                        <span class="block text-xs text-gray-500 dark:text-gray-400 mb-1">Versi Saat Ini</span>
                        <span class="font-medium text-gray-900 dark:text-white">v{{ $laporan->versi }}</span>
                    </div>
                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-200 dark:border-gray-700">
                        <span class="block text-xs text-gray-500 dark:text-gray-400 mb-1">File Sebelumnya</span>
                        <a href="{{ Storage::url($laporan->file_path) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline font-medium inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            Lihat PDF
                        </a>
                    </div>
                </div>

                <form action="{{ route('mahasiswa.laporan.updateFile', $laporan->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700 border-dashed">
                        <div class="flex items-center gap-3 mb-4">
                            <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-lg text-purple-600 dark:text-purple-400">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            </div>
                            <div>
                                <h4 class="font-bold text-gray-900 dark:text-gray-100">Upload File Revisi (PDF)</h4>
                                <p class="text-sm text-gray-500 dark:text-gray-400">File baru akan menggantikan file sebelumnya. Format: PDF, Max: 5MB</p>
                            </div>
                        </div>
                        <input type="file" name="file" id="file" accept=".pdf" required
                            class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 dark:file:bg-purple-900/20 file:text-purple-700 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-900/40 transition-colors">
                        @error('file')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                        <a href="{{ route('mahasiswa.laporan.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-xl hover:bg-red-900 transition-colors shadow-md hover:shadow-lg inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            Upload Ulang & Ajukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
