<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <a href="{{ route('admin.mahasiswa.index') }}" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">Data Mahasiswa</a>
            <svg class="h-4 w-4 text-gray-300 dark:text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tambah Mahasiswa</h2>
        </div>
    </x-slot>

    <div class="max-w-2xl">
        <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-6 transition-colors duration-300">
            <form action="{{ route('admin.mahasiswa.store') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="nim" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIM <span class="text-red-500">*</span></label>
                    <input type="text" id="nim" name="nim" value="{{ old('nim') }}" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon @error('nim') border-red-400 @enderror" placeholder="Contoh: 202110631031001">
                    @error('nim')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="nama_lengkap" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" id="nama_lengkap" name="nama_lengkap" value="{{ old('nama_lengkap') }}" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon @error('nama_lengkap') border-red-400 @enderror" placeholder="Nama lengkap mahasiswa">
                    @error('nama_lengkap')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="prodi" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program Studi <span class="text-red-500">*</span></label>
                    <input type="text" id="prodi" name="prodi" value="{{ old('prodi') }}" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon @error('prodi') border-red-400 @enderror" placeholder="Contoh: Teknik Informatika">
                    @error('prodi')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <hr class="border-gray-200 dark:border-gray-700">
                <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase tracking-wider">Akun Login Mahasiswa</p>



                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password" name="password" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon @error('password') border-red-400 @enderror" placeholder="Minimal 8 karakter">
                    @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Konfirmasi Password <span class="text-red-500">*</span></label>
                    <input type="password" id="password_confirmation" name="password_confirmation" class="w-full border border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-100 rounded-md px-3 py-2 text-sm focus:ring-undhari-maroon focus:border-undhari-maroon" placeholder="Ulangi password">
                </div>

                <div class="flex items-center gap-3 pt-2">
                    <button type="submit" class="bg-undhari-maroon hover:bg-undhari-maroon/90 text-white text-sm font-medium px-5 py-2 rounded-md transition-colors">Simpan Data</button>
                    <a href="{{ route('admin.mahasiswa.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-200 transition-colors">Batal</a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
