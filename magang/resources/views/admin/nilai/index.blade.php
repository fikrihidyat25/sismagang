<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Nilai') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
            
            {{-- Header & Search --}}
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">Nilai Akhir Mahasiswa</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400">Pantau rekapitulasi nilai akhir mahasiswa PKL.</p>
                </div>
                
                <form action="{{ route('admin.nilai.index') }}" method="GET" class="w-full md:w-1/3 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mahasiswa / dosen..." class="pl-10 w-full rounded-lg border-gray-300 dark:border-gray-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 shadow-sm focus:border-undhari-maroon focus:ring-undhari-maroon">
                </form>
            </div>

            {{-- Table Card --}}
            <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-sm overflow-hidden transition-colors duration-300">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700 text-xs uppercase text-gray-500 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-4 whitespace-nowrap">Mahasiswa</th>
                                <th class="px-6 py-4 whitespace-nowrap">Dosen Penilai</th>
                                <th class="px-6 py-4 whitespace-nowrap text-center">Nilai Angka</th>
                                <th class="px-6 py-4 whitespace-nowrap text-center">Nilai Huruf</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                            @forelse ($nilais as $nilai)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $nilai->mahasiswa->nama_lengkap ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $nilai->mahasiswa->nim ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900 dark:text-white">{{ $nilai->dosen->nama ?? 'N/A' }}</p>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ $nilai->dosen->nip ?? '-' }}</p>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-sm font-bold bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300">
                                            {{ $nilai->nilai_angka }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        @php
                                            $colorClass = 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300';
                                            if (in_array($nilai->nilai_huruf, ['A', 'A-'])) $colorClass = 'bg-green-100 text-green-800 dark:bg-green-900/40 dark:text-green-300';
                                            elseif (in_array($nilai->nilai_huruf, ['B+', 'B', 'B-'])) $colorClass = 'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300';
                                            elseif (in_array($nilai->nilai_huruf, ['C+', 'C'])) $colorClass = 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/40 dark:text-yellow-300';
                                            elseif (in_array($nilai->nilai_huruf, ['D', 'E'])) $colorClass = 'bg-red-100 text-red-800 dark:bg-red-900/40 dark:text-red-300';
                                        @endphp
                                        <span class="inline-flex items-center justify-center w-8 h-8 rounded-full text-sm font-bold {{ $colorClass }}">
                                            {{ $nilai->nilai_huruf }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500 dark:text-gray-400">
                                        <div class="flex flex-col items-center justify-center">
                                            <svg class="h-12 w-12 text-gray-400 dark:text-gray-500 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                            <p>Belum ada data nilai akhir.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($nilais->hasPages())
                <div class="p-4 border-t border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-800/50">
                    {{ $nilais->links() }}
                </div>
                @endif
            </div>
            
    </div>
</x-app-layout>
