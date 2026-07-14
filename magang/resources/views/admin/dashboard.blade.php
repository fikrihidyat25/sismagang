<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Admin</h2>
    </x-slot>

    <div class="space-y-6">
        {{-- Statistik Ringkasan --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            {{-- Total Mahasiswa --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4 transition-colors duration-300">
                <div class="bg-blue-50 dark:bg-blue-900/30 rounded-full p-4">
                    <svg class="h-7 w-7 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Mahasiswa PKL</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_mahasiswa'] }}</p>
                </div>
            </div>

            {{-- Total Dosen --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4 transition-colors duration-300">
                <div class="bg-green-50 dark:bg-green-900/30 rounded-full p-4">
                    <svg class="h-7 w-7 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Dosen Pembimbing</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_dosen'] }}</p>
                </div>
            </div>

            {{-- Total Tempat PKL --}}
            <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 flex items-center gap-4 transition-colors duration-300">
                <div class="bg-undhari-maroon/10 dark:bg-red-900/30 rounded-full p-4">
                    <svg class="h-7 w-7 text-undhari-maroon dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Tempat PKL</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-gray-100">{{ $stats['total_tempat_pkl'] }}</p>
                </div>
            </div>
        </div>

        {{-- Pengajuan Terbaru (Recent Applications) --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 transition-colors duration-300 flex flex-col">
            <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
                <div>
                    <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100">Pengajuan PKL Terbaru</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Menunggu verifikasi admin</p>
                </div>
                <a href="{{ route('admin.pengajuan.index') }}" class="text-sm text-undhari-maroon dark:text-red-400 hover:underline font-medium">Lihat Semua</a>
            </div>
            <div class="p-0 overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                        <tr>
                            <th class="px-6 py-3 whitespace-nowrap">Mahasiswa</th>
                            <th class="px-6 py-3 whitespace-nowrap">Tempat PKL</th>
                            <th class="px-6 py-3 whitespace-nowrap">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        {{-- Placeholder Data --}}
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900 dark:text-white">Budi Santoso</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Teknik Informatika</p>
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">PT. Teknologi Indonesia</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300 rounded-full">Menunggu</span>
                            </td>
                        </tr>
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-900 dark:text-white">Siti Aminah</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Sistem Informasi</p>
                            </td>
                            <td class="px-6 py-4 text-gray-700 dark:text-gray-300">Dinas Kominfo</td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 text-xs font-medium bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 rounded-full">Disetujui</span>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Quick Action Links --}}
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
            <h3 class="text-base font-semibold text-gray-800 dark:text-gray-100 mb-4">Akses Cepat</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <a href="{{ route('admin.mahasiswa.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:border-undhari-maroon dark:hover:border-undhari-maroon transition-colors text-center group">
                    <svg class="h-6 w-6 text-blue-500 dark:text-blue-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">Data Mahasiswa</span>
                </a>
                <a href="{{ route('admin.dosen.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:border-undhari-maroon dark:hover:border-undhari-maroon transition-colors text-center group">
                    <svg class="h-6 w-6 text-green-500 dark:text-green-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">Data Dosen</span>
                </a>
                <a href="{{ route('admin.tempat-pkl.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:border-undhari-maroon dark:hover:border-undhari-maroon transition-colors text-center group">
                    <svg class="h-6 w-6 text-undhari-maroon dark:text-red-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">Tempat PKL</span>
                </a>
                <a href="{{ route('admin.pengajuan.index') }}" class="flex flex-col items-center gap-2 p-4 rounded-lg border border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:border-undhari-maroon dark:hover:border-undhari-maroon transition-colors text-center group">
                    <svg class="h-6 w-6 text-yellow-500 dark:text-yellow-400 group-hover:scale-110 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    <span class="text-xs font-medium text-gray-600 dark:text-gray-300 group-hover:text-gray-900 dark:group-hover:text-white transition-colors">Verifikasi Pengajuan</span>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
