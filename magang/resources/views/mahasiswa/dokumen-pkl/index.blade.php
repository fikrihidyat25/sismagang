<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dokumen PKL</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        @if(!$pengajuanAktif)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Belum Memiliki Pengajuan yang Disetujui</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-lg mx-auto">Kamu hanya dapat mengunggah dokumen PKL jika pengajuan PKL kamu telah disetujui oleh Admin.</p>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Unggah Dokumen PKL</h3>
                </div>
                <div class="p-6 md:p-8">
                    <form action="{{ route('mahasiswa.dokumen.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <!-- Surat Balasan -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-blue-100 dark:bg-blue-900/30 p-2 rounded-lg text-blue-600 dark:text-blue-400">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                    </div>
                                    <h4 class="font-bold text-gray-900 dark:text-gray-100">Surat Balasan Instansi</h4>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Unggah surat persetujuan dari instansi/perusahaan tempat PKL (Format: PDF, Max: 2MB).</p>
                                
                                <div class="mb-4">
                                    <input type="file" name="surat_balasan" id="surat_balasan" accept=".pdf" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 dark:file:bg-blue-900/20 file:text-blue-700 dark:file:text-blue-400 hover:file:bg-blue-100 dark:hover:file:bg-blue-900/40 transition-colors">
                                    @error('surat_balasan')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                                </div>

                                @if($pengajuanAktif->surat_balasan_path)
                                    <div class="flex items-center text-sm font-medium text-green-600 dark:text-green-500">
                                        <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        Dokumen telah diunggah
                                        <a href="{{ Storage::url($pengajuanAktif->surat_balasan_path) }}" target="_blank" class="ml-2 text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center">
                                            Lihat <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                        </a>
                                    </div>
                                @endif
                            </div>

                            <!-- Laporan Akhir -->
                            <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-lg text-purple-600 dark:text-purple-400">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                                    </div>
                                    <h4 class="font-bold text-gray-900 dark:text-gray-100">Laporan Akhir PKL</h4>
                                </div>
                                <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">Unggah laporan akhir PKL yang sudah disetujui (Format: PDF, Max: 5MB).</p>
                                
                                <div class="mb-4">
                                    <input type="file" name="laporan_akhir" id="laporan_akhir" accept=".pdf" class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 dark:file:bg-purple-900/20 file:text-purple-700 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-900/40 transition-colors">
                                    @error('laporan_akhir')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                                </div>

                                @if($pengajuanAktif->laporan_akhir_path)
                                    <div class="flex items-center text-sm font-medium text-green-600 dark:text-green-500">
                                        <svg class="w-5 h-5 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                        Dokumen telah diunggah
                                        <a href="{{ Storage::url($pengajuanAktif->laporan_akhir_path) }}" target="_blank" class="ml-2 text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center">
                                            Lihat <svg class="w-3 h-3 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                                        </a>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700 flex justify-end">
                            <button type="submit" class="px-6 py-3 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-xl hover:bg-red-900 transition-colors shadow-md hover:shadow-lg inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                Simpan / Unggah
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
