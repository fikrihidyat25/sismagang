<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Dashboard Dosen') }}
        </h2>
    </x-slot>

    <div class="space-y-6 text-gray-900 dark:text-gray-300">
        {{-- Welcome Banner --}}
        <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-6 flex items-center gap-5 shadow-sm transition-colors duration-300">
            <div class="bg-blue-100 dark:bg-blue-900/20 p-4 rounded-xl text-blue-600 dark:text-blue-500 flex-shrink-0 transition-colors">
                <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
            </div>
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1 transition-colors">Selamat datang, {{ auth()->user()->nama_lengkap ?? auth()->user()->name }}!</h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm transition-colors">Anda login sebagai Dosen Pembimbing PKL.</p>
            </div>
        </div>

        @if(isset($totalMahasiswa))
        {{-- Stats Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
            <!-- Stat 1 -->
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-5 flex items-center gap-5 shadow-sm hover:border-gray-300 dark:hover:border-gray-700 transition-colors duration-300">
                <div class="bg-indigo-100 dark:bg-indigo-900/20 p-4 rounded-xl text-indigo-600 dark:text-indigo-400 flex-shrink-0 transition-colors">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 transition-colors">Total Mahasiswa</span>
                    <span class="block text-3xl font-bold text-gray-900 dark:text-white leading-none transition-colors">{{ $totalMahasiswa }}</span>
                </div>
            </div>

            <!-- Stat 2 -->
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-5 flex items-center gap-5 shadow-sm hover:border-gray-300 dark:hover:border-gray-700 transition-colors duration-300">
                <div class="bg-yellow-100 dark:bg-yellow-900/20 p-4 rounded-xl text-yellow-600 dark:text-yellow-500 flex-shrink-0 transition-colors">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 transition-colors">Bimbingan Baru</span>
                    <span class="block text-3xl font-bold text-gray-900 dark:text-white leading-none transition-colors">{{ $menungguBimbingan }}</span>
                </div>
            </div>

            <!-- Stat 3 -->
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-5 flex items-center gap-5 shadow-sm hover:border-gray-300 dark:hover:border-gray-700 transition-colors duration-300">
                <div class="bg-red-100 dark:bg-red-900/20 p-4 rounded-xl text-red-600 dark:text-red-500 flex-shrink-0 transition-colors">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 transition-colors">Logbook Baru</span>
                    <span class="block text-3xl font-bold text-gray-900 dark:text-white leading-none transition-colors">{{ $menungguLogbook }}</span>
                </div>
            </div>

            <!-- Stat 4 -->
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 p-5 flex items-center gap-5 shadow-sm hover:border-gray-300 dark:hover:border-gray-700 transition-colors duration-300">
                <div class="bg-green-100 dark:bg-green-900/20 p-4 rounded-xl text-green-600 dark:text-green-500 flex-shrink-0 transition-colors">
                    <svg class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1 transition-colors">Belum Dinilai</span>
                    <span class="block text-3xl font-bold text-gray-900 dark:text-white leading-none transition-colors">{{ $belumDinilai }}</span>
                </div>
            </div>
        </div>

        <div class="flex flex-col gap-6">
            {{-- Recent Activities --}}
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm transition-colors duration-300">
                <div class="border-b border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent px-6 py-4 flex justify-between items-center transition-colors">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase transition-colors">Permintaan Bimbingan Terbaru</h3>
                    <a href="{{ route('dosen.bimbingan.index') }}" class="text-xs text-blue-600 dark:text-blue-500 hover:text-blue-800 dark:hover:text-blue-400 hover:underline transition-colors">Lihat Semua</a>
                </div>
                <div class="p-0">
                    <ul class="divide-y divide-gray-100 dark:divide-gray-800 transition-colors">
                        @forelse($recentBimbingans as $bimbingan)
                        <li class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-[#222222] transition-colors">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm font-bold text-gray-900 dark:text-gray-200 transition-colors">{{ $bimbingan->mahasiswa->nama_lengkap ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500 transition-colors">Draft Laporan Akhir • {{ \Carbon\Carbon::parse($bimbingan->tanggal_pengajuan)->diffForHumans() }}</p>
                                </div>
                                <div>
                                    <a href="{{ route('dosen.bimbingan.index') }}" class="px-3 py-1 bg-yellow-100 text-yellow-700 hover:bg-yellow-200 dark:bg-yellow-900/30 dark:text-yellow-500 text-xs font-bold rounded dark:hover:bg-yellow-900/50 transition-colors">Review</a>
                                </div>
                            </div>
                        </li>
                        @empty
                        <li class="px-6 py-8 text-center text-gray-500 text-sm font-medium transition-colors">
                            Tidak ada permintaan bimbingan baru.
                        </li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="bg-white dark:bg-[#1a1a1a] rounded-xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm transition-colors duration-300">
                <div class="border-b border-gray-200 dark:border-gray-800 bg-gray-50/50 dark:bg-transparent px-6 py-4 transition-colors">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase transition-colors">Akses Cepat</h3>
                </div>
                <div class="p-6 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-4">
                    <a href="{{ route('dosen.mahasiswa.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-800 rounded-xl hover:border-indigo-300 hover:bg-indigo-50 dark:hover:border-indigo-500/50 dark:hover:bg-indigo-900/10 transition-all group">
                        <div class="bg-indigo-100 text-indigo-600 dark:bg-indigo-900/20 p-3 rounded-lg dark:text-indigo-400 group-hover:bg-indigo-200 dark:group-hover:bg-indigo-900/40 transition-colors mr-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-200 group-hover:text-indigo-700 dark:group-hover:text-indigo-300 transition-colors">Daftar Mahasiswa</h4>
                        </div>
                    </a>
                    
                    <a href="{{ route('dosen.bimbingan.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-800 rounded-xl hover:border-yellow-300 hover:bg-yellow-50 dark:hover:border-yellow-500/50 dark:hover:bg-yellow-900/10 transition-all group">
                        <div class="bg-yellow-100 text-yellow-600 dark:bg-yellow-900/20 p-3 rounded-lg dark:text-yellow-500 group-hover:bg-yellow-200 dark:group-hover:bg-yellow-900/40 transition-colors mr-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-200 group-hover:text-yellow-700 dark:group-hover:text-yellow-400 transition-colors">Bimbingan</h4>
                        </div>
                    </a>

                    <a href="{{ route('dosen.logbook.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-800 rounded-xl hover:border-red-300 hover:bg-red-50 dark:hover:border-red-500/50 dark:hover:bg-red-900/10 transition-all group">
                        <div class="bg-red-100 text-red-600 dark:bg-red-900/20 p-3 rounded-lg dark:text-red-500 group-hover:bg-red-200 dark:group-hover:bg-red-900/40 transition-colors mr-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-200 group-hover:text-red-700 dark:group-hover:text-red-400 transition-colors">Logbook</h4>
                        </div>
                    </a>
                    
                    <a href="{{ route('dosen.nilai.index') }}" class="flex items-center p-4 border border-gray-200 dark:border-gray-800 rounded-xl hover:border-green-300 hover:bg-green-50 dark:hover:border-green-500/50 dark:hover:bg-green-900/10 transition-all group">
                        <div class="bg-green-100 text-green-600 dark:bg-green-900/20 p-3 rounded-lg dark:text-green-500 group-hover:bg-green-200 dark:group-hover:bg-green-900/40 transition-colors mr-3">
                            <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                        </div>
                        <div>
                            <h4 class="font-bold text-sm text-gray-900 dark:text-gray-200 group-hover:text-green-700 dark:group-hover:text-green-400 transition-colors">Penilaian</h4>
                        </div>
                    </a>
                </div>
            </div>
        </div>
        @endif
    </div>
</x-app-layout>
