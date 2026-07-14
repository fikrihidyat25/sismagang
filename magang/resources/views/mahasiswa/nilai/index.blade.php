<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nilai Akhir PKL</h2>
    </x-slot>

    <div class="space-y-6">
        @if(!$pengajuanAktif)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Belum Memiliki Pengajuan yang Disetujui</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-lg mx-auto">Kamu belum memiliki nilai karena belum ada pengajuan PKL yang disetujui.</p>
                </div>
            </div>
        @elseif(!$nilai)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-4 rounded-full mb-4 inline-block text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-800/50">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Nilai Belum Dikeluarkan</h3>
                    <p class="text-gray-500 dark:text-gray-400 max-w-lg mx-auto">Dosen pembimbing kamu belum menginputkan nilai akhir PKL. Silakan selesaikan laporan akhir dan bimbingan terlebih dahulu.</p>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden max-w-2xl mx-auto transition-colors duration-300">
                <div class="bg-undhari-maroon px-6 py-6 text-center">
                    <h3 class="text-white font-bold text-lg uppercase tracking-wider">Transkrip Nilai PKL</h3>
                </div>
                <div class="p-8">
                    <div class="space-y-4 mb-8">
                        <div class="grid grid-cols-3 border-b border-gray-100 dark:border-gray-700 pb-2 text-sm">
                            <div class="text-gray-500 dark:text-gray-400 col-span-1">Nama Lengkap</div>
                            <div class="font-medium text-gray-900 dark:text-gray-100 col-span-2">: {{ $pengajuanAktif->mahasiswa->nama_lengkap }}</div>
                        </div>
                        <div class="grid grid-cols-3 border-b border-gray-100 dark:border-gray-700 pb-2 text-sm">
                            <div class="text-gray-500 dark:text-gray-400 col-span-1">NIM</div>
                            <div class="font-medium text-gray-900 dark:text-gray-100 col-span-2">: {{ $pengajuanAktif->mahasiswa->nim }}</div>
                        </div>
                        <div class="grid grid-cols-3 border-b border-gray-100 dark:border-gray-700 pb-2 text-sm">
                            <div class="text-gray-500 dark:text-gray-400 col-span-1">Tempat PKL</div>
                            <div class="font-medium text-gray-900 dark:text-gray-100 col-span-2">: {{ $pengajuanAktif->tempatPkl->nama_instansi }}</div>
                        </div>
                        <div class="grid grid-cols-3 border-b border-gray-100 dark:border-gray-700 pb-2 text-sm">
                            <div class="text-gray-500 dark:text-gray-400 col-span-1">Dosen Pembimbing</div>
                            <div class="font-medium text-gray-900 dark:text-gray-100 col-span-2">: {{ $nilai->dosen->nama_lengkap ?? $pengajuanAktif->dosen->nama_lengkap }}</div>
                        </div>
                    </div>

                    <div class="flex flex-col md:flex-row items-center justify-center gap-8 py-6 bg-gray-50 dark:bg-gray-900/50 rounded-xl border border-gray-200 dark:border-gray-700">
                        <div class="text-center">
                            <span class="block text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-2">Nilai Angka</span>
                            <span class="block text-5xl font-bold text-gray-900 dark:text-gray-100">{{ $nilai->nilai_angka }}</span>
                        </div>
                        <div class="hidden md:block w-px h-16 bg-gray-300 dark:bg-gray-700"></div>
                        <div class="text-center">
                            <span class="block text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-widest mb-2">Nilai Huruf</span>
                            <span class="block text-5xl font-bold text-undhari-maroon dark:text-red-500">{{ $nilai->nilai_huruf }}</span>
                        </div>
                    </div>
                    
                    <div class="mt-8 text-center">
                        <p class="text-sm text-gray-500 dark:text-gray-400">Nilai ini bersifat final dan telah disetujui oleh dosen pembimbing. Selamat atas kelulusan PKL kamu!</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
