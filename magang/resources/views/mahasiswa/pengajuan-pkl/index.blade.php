<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengajuan PKL</h2>
    </x-slot>

    <div class="space-y-6">
        <x-alert />

        @if(!$pengajuanAktif)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="p-8 text-center">
                    <svg class="w-16 h-16 text-gray-400 dark:text-gray-500 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                    <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Belum Ada Pengajuan</h3>
                    <p class="text-gray-500 dark:text-gray-400 mb-6 max-w-lg mx-auto">Kamu belum mengajukan tempat PKL atau pengajuan sebelumnya ditolak. Silakan ajukan kembali dengan memilih tempat PKL yang tersedia.</p>
                    <a href="{{ route('mahasiswa.pengajuan.create') }}" class="inline-flex items-center gap-2 bg-undhari-maroon hover:bg-red-900 text-white px-6 py-3 rounded-xl font-semibold transition-colors shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                        Buat Pengajuan Baru
                    </a>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
                <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4 flex justify-between items-center">
                    <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Detail Pengajuan Saat Ini</h3>
                    @if($pengajuanAktif->status === 'menunggu')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 border border-yellow-200 dark:border-yellow-800/50">Sedang Diproses Admin</span>
                    @elseif($pengajuanAktif->status === 'disetujui')
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 border border-green-200 dark:border-green-800/50">Pengajuan Disetujui</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 border border-red-200 dark:border-red-800/50">Pengajuan Ditolak</span>
                    @endif
                </div>
                <div class="p-6 md:p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-8">
                        <div>
                            <span class="block text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Tempat PKL Tujuan</span>
                            <span class="block text-lg font-bold text-gray-900 dark:text-gray-100">{{ $pengajuanAktif->tempatPkl->nama_instansi }}</span>
                            <span class="block text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $pengajuanAktif->tempatPkl->alamat }}</span>
                        </div>
                        
                        <div>
                            <span class="block text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Tanggal Pengajuan</span>
                            <span class="block text-base font-medium text-gray-900 dark:text-gray-100">{{ $pengajuanAktif->created_at->format('d M Y, H:i') }}</span>
                        </div>

                        @if($pengajuanAktif->status === 'disetujui' && $pengajuanAktif->dosen_id)
                        <div>
                            <span class="block text-sm font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider mb-1">Dosen Pembimbing</span>
                            <span class="block text-base font-medium text-gray-900 dark:text-gray-100">{{ $pengajuanAktif->dosen->nama_lengkap }}</span>
                            <span class="block text-sm text-gray-600 dark:text-gray-400 mt-1">NIDN: {{ $pengajuanAktif->dosen->nidn }}</span>
                        </div>
                        @endif

                        @if($pengajuanAktif->catatan_admin)
                        <div class="md:col-span-2 mt-2 bg-orange-50 dark:bg-orange-900/20 p-4 rounded-lg border border-orange-100 dark:border-orange-800/30">
                            <span class="block text-sm font-semibold text-orange-900 dark:text-orange-400 mb-1 flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Catatan dari Admin:
                            </span>
                            <span class="block text-sm text-orange-800 dark:text-orange-300">{{ $pengajuanAktif->catatan_admin }}</span>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            @if($pengajuanAktif->status === 'ditolak')
            <div class="mt-6 text-center">
                <a href="{{ route('mahasiswa.pengajuan.create') }}" class="inline-flex items-center gap-2 bg-undhari-maroon hover:bg-red-900 text-white px-6 py-3 rounded-xl font-semibold transition-colors shadow-sm hover:shadow-md">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                    Ajukan Tempat PKL Lain
                </a>
            </div>
            @endif
        @endif
    </div>
</x-app-layout>
