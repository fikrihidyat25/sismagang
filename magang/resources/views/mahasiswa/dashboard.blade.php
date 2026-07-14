<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dashboard Mahasiswa</h2>
    </x-slot>

    <div class="space-y-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg border border-gray-200 dark:border-gray-700 transition-colors duration-300">
            <div class="p-6 text-gray-900 dark:text-gray-100">
                <div class="flex items-center gap-4 mb-4">
                    <div class="bg-blue-100 dark:bg-blue-900/30 p-3 rounded-full text-blue-600 dark:text-blue-400">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Selamat datang, {{ auth()->user()->name }}!</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm">NIM: {{ auth()->user()->username }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <!-- STATUS PKL SECTION -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Status PKL Saat Ini</h3>
                </div>
                <div class="p-6 md:p-8">
                    @if(!$pengajuanAktif)
                        <div class="flex flex-col items-center justify-center py-6 text-center">
                            <div class="bg-gray-100 dark:bg-gray-700 p-4 rounded-full mb-4">
                                <svg class="w-10 h-10 text-gray-400 dark:text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                            </div>
                            <h4 class="text-xl font-bold text-gray-900 dark:text-white mb-2">Belum Mendaftar</h4>
                            <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-md">Kamu belum mengajukan tempat PKL. Silakan cari instansi atau perusahaan untuk tempat PKL kamu, lalu ajukan melalui sistem.</p>
                            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="bg-undhari-maroon hover:bg-red-900 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-md hover:shadow-lg inline-flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                                Ajukan Tempat PKL
                            </a>
                        </div>
                    @else
                        <div class="flex flex-col md:flex-row md:items-center gap-6">
                            <div class="flex-shrink-0">
                                @if($pengajuanAktif->status === 'menunggu')
                                    <div class="w-16 h-16 bg-yellow-100 dark:bg-yellow-900/30 rounded-full flex items-center justify-center text-yellow-600 dark:text-yellow-400 shadow-sm border border-yellow-200 dark:border-yellow-800/50">
                                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                    </div>
                                @elseif($pengajuanAktif->status === 'disetujui')
                                    <div class="w-16 h-16 bg-green-100 dark:bg-green-900/30 rounded-full flex items-center justify-center text-green-600 dark:text-green-400 shadow-sm border border-green-200 dark:border-green-800/50">
                                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                    </div>
                                @else
                                    <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center text-red-600 dark:text-red-400 shadow-sm border border-red-200 dark:border-red-800/50">
                                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                    </div>
                                @endif
                            </div>
                            <div class="flex-grow">
                                <h4 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
                                    @if($pengajuanAktif->status === 'menunggu')
                                        Sedang Diproses Admin
                                    @elseif($pengajuanAktif->status === 'disetujui')
                                        Pengajuan Disetujui! 🎉
                                    @else
                                        Pengajuan Ditolak
                                    @endif
                                </h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div class="bg-gray-50 dark:bg-gray-900/50 p-4 rounded-lg border border-gray-100 dark:border-gray-700">
                                        <span class="text-xs text-gray-500 dark:text-gray-400 uppercase tracking-wider block mb-1">Tujuan PKL</span>
                                        <span class="font-semibold text-gray-900 dark:text-gray-100">{{ $pengajuanAktif->tempatPkl->nama_instansi }}</span>
                                    </div>
                                    @if($pengajuanAktif->dosen_id)
                                        <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800/50">
                                            <span class="text-xs text-blue-600 dark:text-blue-400 uppercase tracking-wider block mb-1">Dosen Pembimbing</span>
                                            <span class="font-semibold text-blue-900 dark:text-blue-100">{{ $pengajuanAktif->dosen->nama_lengkap }}</span>
                                        </div>
                                    @endif
                                </div>
                                @if($pengajuanAktif->catatan_admin)
                                    <div class="mt-4 bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg border border-orange-100 dark:border-orange-800/50 flex items-start gap-3">
                                        <svg class="w-5 h-5 text-orange-500 dark:text-orange-400 mt-0.5 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                        <div>
                                            <span class="text-sm font-semibold text-orange-900 dark:text-orange-300 block mb-0.5">Catatan Admin:</span>
                                            <span class="text-sm text-orange-800 dark:text-orange-200">{{ $pengajuanAktif->catatan_admin }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- QUICK LINKS SECTION -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Quick Links</h3>
                </div>
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-blue-400 dark:hover:border-blue-500 hover:shadow-md hover:bg-blue-50 dark:hover:bg-blue-900/20 transition-all group">
                            <div class="bg-blue-100 dark:bg-blue-900/40 p-3 rounded-lg text-blue-600 dark:text-blue-400 group-hover:bg-blue-200 dark:group-hover:bg-blue-900/60 transition-colors mr-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-blue-700 dark:group-hover:text-blue-300">Pengajuan PKL</h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Formulir pendaftaran</span>
                            </div>
                        </a>

                        <a href="{{ route('mahasiswa.logbook.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-purple-400 dark:hover:border-purple-500 hover:shadow-md hover:bg-purple-50 dark:hover:bg-purple-900/20 transition-all group">
                            <div class="bg-purple-100 dark:bg-purple-900/40 p-3 rounded-lg text-purple-600 dark:text-purple-400 group-hover:bg-purple-200 dark:group-hover:bg-purple-900/60 transition-colors mr-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-purple-700 dark:group-hover:text-purple-300">Isi Logbook</h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Catatan harian PKL</span>
                            </div>
                        </a>

                        <a href="{{ route('mahasiswa.bimbingan.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-green-400 dark:hover:border-green-500 hover:shadow-md hover:bg-green-50 dark:hover:bg-green-900/20 transition-all group">
                            <div class="bg-green-100 dark:bg-green-900/40 p-3 rounded-lg text-green-600 dark:text-green-400 group-hover:bg-green-200 dark:group-hover:bg-green-900/60 transition-colors mr-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-green-700 dark:group-hover:text-green-300">Bimbingan</h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Draft laporan akhir</span>
                            </div>
                        </a>
                        
                        <a href="{{ route('mahasiswa.nilai.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-700 rounded-xl hover:border-orange-400 dark:hover:border-orange-500 hover:shadow-md hover:bg-orange-50 dark:hover:bg-orange-900/20 transition-all group">
                            <div class="bg-orange-100 dark:bg-orange-900/40 p-3 rounded-lg text-orange-600 dark:text-orange-400 group-hover:bg-orange-200 dark:group-hover:bg-orange-900/60 transition-colors mr-4">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                            </div>
                            <div>
                                <h4 class="font-semibold text-gray-900 dark:text-gray-100 group-hover:text-orange-700 dark:group-hover:text-orange-300">Nilai Akhir</h4>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Hasil penilaian PKL</span>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
