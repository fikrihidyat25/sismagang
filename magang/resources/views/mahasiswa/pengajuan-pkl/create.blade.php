<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">Pengajuan PKL</a>
            <svg class="w-4 h-4 text-gray-400 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Buat Pengajuan Baru</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden transition-colors duration-300">
            <div class="p-6 md:p-8">
                <form action="{{ route('mahasiswa.pengajuan.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-6">
                        <label for="tempat_pkl_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pilih Tempat PKL <span class="text-red-500">*</span></label>
                        <select id="tempat_pkl_id" name="tempat_pkl_id" required class="w-full border border-gray-300 dark:border-gray-700 rounded-lg px-4 py-3 text-sm focus:ring-2 focus:ring-undhari-maroon focus:border-undhari-maroon bg-gray-50 dark:bg-gray-900 dark:text-gray-100">
                            <option value="">-- Silakan Pilih Instansi/Perusahaan --</option>
                            @foreach($tempatPkls as $tempat)
                                <option value="{{ $tempat->id }}" {{ old('tempat_pkl_id') == $tempat->id ? 'selected' : '' }}>
                                    {{ $tempat->nama_instansi }} - {{ Str::limit($tempat->alamat, 50) }}
                                </option>
                            @endforeach
                        </select>
                        @error('tempat_pkl_id')<p class="text-xs text-red-500 mt-2">{{ $message }}</p>@enderror
                    </div>
                    
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-4 rounded-lg border border-blue-100 dark:border-blue-800/30 flex gap-3 mb-8">
                        <svg class="w-5 h-5 text-blue-500 dark:text-blue-400 flex-shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        <div class="text-sm text-blue-800 dark:text-blue-300">
                            <p class="font-semibold mb-1">Informasi</p>
                            <p>Pastikan tempat PKL yang dipilih sudah dikonfirmasi secara lisan/informal bahwa mereka menerima mahasiswa PKL. Pengajuan akan direview oleh Admin Program Studi sebelum disetujui.</p>
                        </div>
                    </div>

                    <div class="flex justify-end gap-3 pt-5 border-t border-gray-100 dark:border-gray-700">
                        <a href="{{ route('mahasiswa.pengajuan.index') }}" class="px-5 py-2.5 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                            Batal
                        </a>
                        <button type="submit" class="px-5 py-2.5 text-sm font-medium text-white bg-undhari-maroon border border-transparent rounded-lg hover:bg-red-900 transition-colors shadow-sm">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
