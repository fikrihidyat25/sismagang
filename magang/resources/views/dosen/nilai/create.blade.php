<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Form Penilaian') }}
        </h2>
    </x-slot>

    <div class="max-w-3xl mx-auto space-y-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm rounded-xl border border-gray-200 dark:border-gray-700 transition-colors duration-300">
            <div class="border-b border-gray-100 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-900/50 px-6 py-4 flex justify-between items-center">
                <h3 class="text-gray-600 dark:text-gray-400 font-bold text-sm tracking-widest uppercase">Input Nilai Akhir</h3>
                <a href="{{ route('dosen.nilai.index') }}" class="text-sm text-blue-600 dark:text-blue-400 hover:underline">Kembali</a>
            </div>
            
            <div class="p-6 md:p-8">
                {{-- Data Mahasiswa --}}
                <div class="bg-gray-50 dark:bg-gray-900/50 rounded-lg p-4 mb-6 border border-gray-100 dark:border-gray-700">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Nama Mahasiswa</span>
                            <span class="block text-gray-900 dark:text-gray-100 font-medium">{{ $pengajuan->mahasiswa->nama_lengkap }}</span>
                        </div>
                        <div>
                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">NIM</span>
                            <span class="block text-gray-900 dark:text-gray-100 font-medium">{{ $pengajuan->mahasiswa->nim }}</span>
                        </div>
                        <div class="md:col-span-2">
                            <span class="block text-xs font-semibold text-gray-500 dark:text-gray-400 uppercase">Tempat PKL</span>
                            <span class="block text-gray-900 dark:text-gray-100 font-medium">{{ $pengajuan->tempatPkl->nama_instansi }}</span>
                        </div>
                    </div>
                </div>

                <form action="{{ route('dosen.nilai.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="mahasiswa_id" value="{{ $pengajuan->mahasiswa_id }}">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                        <div>
                            <label for="nilai_angka" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nilai Angka (0-100)</label>
                            <input type="number" step="0.01" name="nilai_angka" id="nilai_angka" value="{{ old('nilai_angka', $nilai->nilai_angka ?? '') }}" required min="0" max="100" class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 shadow-sm focus:border-undhari-maroon focus:ring focus:ring-undhari-maroon focus:ring-opacity-50">
                            @error('nilai_angka')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div x-data="{ 
                            angka: '{{ old('nilai_angka', $nilai->nilai_angka ?? '') }}', 
                            huruf: '{{ old('nilai_huruf', $nilai->nilai_huruf ?? '') }}',
                            hitungHuruf() {
                                let val = parseFloat(this.angka);
                                if(isNaN(val)) { this.huruf = ''; return; }
                                if(val >= 85) this.huruf = 'A';
                                else if(val >= 80) this.huruf = 'A-';
                                else if(val >= 75) this.huruf = 'B+';
                                else if(val >= 70) this.huruf = 'B';
                                else if(val >= 65) this.huruf = 'B-';
                                else if(val >= 60) this.huruf = 'C+';
                                else if(val >= 55) this.huruf = 'C';
                                else if(val >= 40) this.huruf = 'D';
                                else this.huruf = 'E';
                            }
                        }">
                            <label for="nilai_huruf" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nilai Huruf (Otomatis / Manual)</label>
                            <select name="nilai_huruf" id="nilai_huruf" x-model="huruf" required class="w-full rounded-md border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100 shadow-sm focus:border-undhari-maroon focus:ring focus:ring-undhari-maroon focus:ring-opacity-50">
                                <option value="">Pilih Huruf</option>
                                <option value="A">A</option>
                                <option value="A-">A-</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="B-">B-</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                                <option value="E">E</option>
                            </select>
                            @error('nilai_huruf')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            
                            {{-- Script for auto-calculate --}}
                            <script>
                                document.getElementById('nilai_angka').addEventListener('input', function(e) {
                                    let val = parseFloat(e.target.value);
                                    let select = document.getElementById('nilai_huruf');
                                    if(isNaN(val)) return;
                                    
                                    if(val >= 85) select.value = 'A';
                                    else if(val >= 80) select.value = 'A-';
                                    else if(val >= 75) select.value = 'B+';
                                    else if(val >= 70) select.value = 'B';
                                    else if(val >= 65) select.value = 'B-';
                                    else if(val >= 60) select.value = 'C+';
                                    else if(val >= 55) select.value = 'C';
                                    else if(val >= 40) select.value = 'D';
                                    else select.value = 'E';
                                    
                                    // Trigger change event for alpine js if any
                                    select.dispatchEvent(new Event('change'));
                                });
                            </script>
                        </div>
                    </div>
                    
                    <div class="mt-8 flex justify-end">
                        <button type="submit" class="px-6 py-2.5 bg-undhari-maroon hover:bg-red-900 text-white font-semibold rounded-lg shadow-md transition-colors inline-flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" /></svg>
                            Simpan Nilai
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
