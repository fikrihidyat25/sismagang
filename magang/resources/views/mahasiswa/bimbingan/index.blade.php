<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Bimbingan PKL</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        @if(!$pengajuanAktif)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Belum Memiliki Pengajuan yang Disetujui</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-lg mx-auto">Kamu hanya dapat melakukan bimbingan jika pengajuan PKL kamu telah disetujui oleh Admin.</p>
                </div>
            </div>
        @elseif(!$pengajuanAktif->dosen_id)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <div class="bg-yellow-100 dark:bg-yellow-900/30 p-4 rounded-full mb-4 inline-block text-yellow-600 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800/50">
                        <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Dosen Pembimbing Belum Ditetapkan</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-lg mx-auto">Pengajuan PKL kamu sudah disetujui, namun Admin belum menetapkan dosen pembimbing untuk kamu. Silakan tunggu atau hubungi Admin.</p>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Riwayat Bimbingan</h3>
                    <a href="{{ route('mahasiswa.bimbingan.create') }}" class="inline-flex items-center gap-1 bg-undhari-maroon hover:bg-red-900 text-white px-3 py-1.5 rounded-lg text-sm font-medium transition-colors shadow-sm">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Ajukan Draft
                    </a>
                </div>
                
                <div class="p-6">
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800/30 mb-6 flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div>
                            <span class="block text-sm font-semibold text-blue-900 dark:text-blue-400">Dosen Pembimbing:</span>
                            <span class="block text-sm text-blue-800 dark:text-blue-300">{{ $pengajuanAktif->dosen->nama_lengkap }} (NIDN: {{ $pengajuanAktif->dosen->nidn }})</span>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                            <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-700 dark:text-gray-300 uppercase font-semibold text-xs border-b border-gray-200 dark:border-gray-700">
                                <tr>
                                    <th class="px-6 py-3">Tanggal</th>
                                    <th class="px-6 py-3">Draft Laporan</th>
                                    <th class="px-6 py-3">Catatan Dosen</th>
                                    <th class="px-6 py-3 text-center">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @forelse ($bimbingans as $bimbingan)
                                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                        <td class="px-6 py-4 whitespace-nowrap font-medium text-gray-900 dark:text-gray-100">
                                            {{ \Carbon\Carbon::parse($bimbingan->tanggal_pengajuan)->format('d M Y') }}
                                        </td>
                                        <td class="px-6 py-4">
                                            <a href="{{ Storage::url($bimbingan->file_draft_path) }}" target="_blank" class="text-blue-600 dark:text-blue-400 hover:underline inline-flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3M3 17V7a2 2 0 012-2h6l2 2h6a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2z" /></svg>
                                                Lihat Draft
                                            </a>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if($bimbingan->catatan_dosen)
                                                <p class="text-gray-700 dark:text-gray-300">{{ $bimbingan->catatan_dosen }}</p>
                                            @else
                                                <span class="text-gray-400 dark:text-gray-500 italic">Belum ada catatan</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 text-center">
                                            @if ($bimbingan->status === 'menunggu')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400">Menunggu Review</span>
                                            @elseif ($bimbingan->status === 'disetujui')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400">ACC</span>
                                            @else
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400">Revisi</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                            Belum ada riwayat bimbingan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
