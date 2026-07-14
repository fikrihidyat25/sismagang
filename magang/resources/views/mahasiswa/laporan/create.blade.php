<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Upload Laporan PKL</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        <div class="flex items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
            <a href="{{ route('mahasiswa.laporan.index') }}" class="hover:text-undhari-maroon transition-colors">Laporan PKL</a>
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <span class="text-gray-900 dark:text-gray-100 font-medium">Upload Baru</span>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4">
                <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Upload Laporan Baru</h3>
            </div>
            <div class="p-6 md:p-8">
                <form action="{{ route('mahasiswa.laporan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-6">
                        {{-- Judul Laporan --}}
                        <div>
                            <label for="judul" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Judul Laporan <span class="text-red-500">*</span></label>
                            <input type="text" name="judul" id="judul" value="{{ old('judul') }}" required
                                class="w-full rounded-lg border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 shadow-sm focus:border-undhari-maroon focus:ring focus:ring-undhari-maroon focus:ring-opacity-50 transition-colors"
                                placeholder="Contoh: Laporan Akhir PKL di PT. Telkom Indonesia">
                            @error('judul')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                        </div>

                        {{-- File Upload --}}
                        <div>
                            <label for="file" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">File Laporan (PDF) <span class="text-red-500">*</span></label>
                            <div class="bg-gray-50 dark:bg-gray-900/50 p-6 rounded-xl border border-gray-200 dark:border-gray-700 border-dashed">
                                <div class="flex items-center gap-3 mb-4">
                                    <div class="bg-purple-100 dark:bg-purple-900/30 p-2 rounded-lg text-purple-600 dark:text-purple-400">
                                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 dark:text-gray-100">Upload File PDF</h4>
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Format: PDF, Maksimal: 5MB</p>
                                    </div>
                                </div>
                                <input type="file" name="file" id="file" accept=".pdf" required
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-purple-50 dark:file:bg-purple-900/20 file:text-purple-700 dark:file:text-purple-400 hover:file:bg-purple-100 dark:hover:file:bg-purple-900/40 transition-colors">
                                @error('file')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mt-8 pt-5 border-t border-gray-100 dark:border-gray-700 flex justify-end gap-3">
                        <a href="{{ route('mahasiswa.laporan.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-xl hover:bg-red-900 transition-colors shadow-md hover:shadow-lg inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" /></svg>
                            Upload & Ajukan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
