<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi Pengajuan PKL</h2>
    </x-slot>

    <div class="space-y-4">
        <x-alert />

        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden shadow-sm transition-colors duration-300">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
                    <thead class="bg-gray-50 dark:bg-gray-900/50 text-gray-700 dark:text-gray-300 uppercase font-semibold text-xs border-b border-gray-200 dark:border-gray-700">
                        <tr>
                            <th class="px-6 py-3">#</th>
                            <th class="px-6 py-3">Mahasiswa</th>
                            <th class="px-6 py-3">Tempat PKL</th>
                            <th class="px-6 py-3">Dosen Pembimbing</th>
                            <th class="px-6 py-3 text-center">Status</th>
                            <th class="px-6 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                        @forelse ($pengajuans as $pengajuan)
                            <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                <td class="px-6 py-4 text-gray-500 dark:text-gray-400">{{ $pengajuans->firstItem() + $loop->index }}</td>
                                <td class="px-6 py-4">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->mahasiswa->nama_lengkap }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">{{ $pengajuan->mahasiswa->nim }}</div>
                                </td>
                                <td class="px-6 py-4 text-gray-700 dark:text-gray-300">
                                    {{ $pengajuan->tempatPkl->nama_instansi }}
                                </td>
                                <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                                    {{ $pengajuan->dosen->nama_lengkap ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($pengajuan->status === 'menunggu')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-400 border border-transparent dark:border-yellow-800/50">Menunggu</span>
                                    @elseif ($pengajuan->status === 'disetujui')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-400 border border-transparent dark:border-green-800/50">Disetujui</span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-400 border border-transparent dark:border-red-800/50">Ditolak</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">
                                        @if ($pengajuan->status === 'menunggu')
                                            <a href="{{ route('admin.pengajuan.edit', $pengajuan) }}" class="text-xs bg-blue-50 dark:bg-blue-900/30 hover:bg-blue-100 dark:hover:bg-blue-900/50 text-blue-700 dark:text-blue-400 px-3 py-1.5 rounded-md font-medium transition-colors">Verifikasi</a>
                                        @else
                                            <a href="{{ route('admin.pengajuan.edit', $pengajuan) }}" class="text-xs bg-gray-100 dark:bg-gray-800 hover:bg-gray-200 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 px-3 py-1.5 rounded-md font-medium transition-colors border border-gray-200 dark:border-gray-600">Detail</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                    Belum ada pengajuan PKL.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            @if ($pengajuans->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-900/50">
                    {{ $pengajuans->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
