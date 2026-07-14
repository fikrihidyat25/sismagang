<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIM PKL - Universitas Dharmas Indonesia</title>

    <!-- Theme Initialization Script to prevent FOUC -->
    <script>
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .text-undhari-red { color: #8B0000; }
        .bg-undhari-red { background-color: #8B0000; }
        .border-undhari-red { border-color: #8B0000; }
        .bg-undhari-yellow { background-color: #FFC107; }
        .text-undhari-yellow { color: #FFC107; }
        
        .dark .dark\:text-red-400 { color: #f87171; }
        .dark .dark\:border-red-400 { border-color: #f87171; }
        .dark .dark\:hover\:text-red-300:hover { color: #fca5a5; }
        .dark .dark\:hover\:border-red-300:hover { border-color: #fca5a5; }
    </style>
</head>
<body class="antialiased bg-white dark:bg-gray-900 text-gray-800 dark:text-gray-200 transition-colors duration-300">

    <!-- Navbar -->
    <div class="fixed top-0 inset-x-0 z-50 flex justify-center pt-3 px-4 pointer-events-none">
        <header class="pointer-events-auto bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border border-gray-200 dark:border-gray-700 rounded-2xl shadow-sm transition-colors duration-300 w-full max-w-4xl">
            <div class="px-4">
                <div class="flex justify-between items-center h-14">
                    
                    <!-- Logo -->
                    <div class="flex items-center space-x-3">
                        <div class="bg-undhari-red p-1 rounded-lg">
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-900 dark:text-white leading-tight text-sm">SIM PKL</span>
                        </div>
                    </div>

                    <!-- Navigation Links -->
                    <nav class="hidden md:flex items-center space-x-5">
                        <a href="#" class="text-gray-900 dark:text-white font-medium text-sm transition">Beranda</a>
                        <a href="#portal" class="text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white font-medium text-sm transition">Akses Portal</a>
                    </nav>

                    <!-- Right Actions -->
                    <div class="flex items-center space-x-4">
                        
                        <!-- Dark Mode Toggle (Liquid Glass) -->
                        <button 
                            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                            @click="isDark = !isDark; isDark ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark'); localStorage.setItem('theme', isDark ? 'dark' : 'light')"
                            class="relative inline-flex h-7 w-12 items-center rounded-full transition-colors duration-300 focus:outline-none shadow-[inset_0_2px_4px_rgba(0,0,0,0.1),_0_1px_2px_rgba(255,255,255,0.4)] border border-gray-200 dark:border-white/20 overflow-hidden"
                            :class="isDark ? 'bg-black/50 backdrop-blur-md' : 'bg-gray-100 backdrop-blur-md'"
                        >
                            <!-- Glass Gradient Overlay -->
                            <div class="absolute inset-0 opacity-50 transition-opacity duration-300 pointer-events-none" :class="isDark ? 'bg-gradient-to-tr from-blue-900/40 to-purple-900/40' : 'bg-gradient-to-tr from-gray-200/40 to-gray-300/40'"></div>
                            <div class="absolute inset-0 shadow-[inset_0_1px_1px_rgba(255,255,255,0.2)] pointer-events-none rounded-full"></div>
                            
                            <!-- Knob -->
                            <span
                                class="inline-block h-5 w-5 transform rounded-full bg-white shadow-lg ring-0 transition duration-300 ease-in-out flex items-center justify-center z-10 border border-gray-200 dark:border-white/50"
                                :class="isDark ? 'translate-x-6 bg-gradient-to-br from-gray-700 to-gray-900 border-gray-600' : 'translate-x-1 bg-gradient-to-br from-white to-gray-100'"
                            >
                                <svg x-show="!isDark" class="h-3 w-3 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                                </svg>
                                <svg x-show="isDark" style="display: none;" class="h-3 w-3 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                                </svg>
                            </span>
                        </button>

                        <a href="{{ route('login') }}" class="bg-black dark:bg-white hover:bg-gray-800 dark:hover:bg-gray-200 text-white dark:text-black px-4 py-2 rounded-lg flex items-center font-medium text-sm transition shadow-sm">
                            Masuk
                        </a>
                    </div>
                </div>
            </div>
        </header>
    </div>

    <!-- Hero Section -->
    <section class="relative bg-gray-900 min-h-screen flex items-center justify-center pt-16">
        <!-- Background Image -->
        <div class="absolute inset-0 z-0">
            <img src="{{ asset('images/gambarlogin.jpg') }}" alt="UNDHARI Campus" class="w-full h-full object-cover object-center" />
            <div class="absolute inset-0 bg-black/60"></div>
        </div>

        <div class="relative z-10 text-center px-4 max-w-4xl mx-auto">
            <!-- Heading -->

            <!-- Heading -->
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-6 leading-tight drop-shadow-md">
                Sistem Informasi <br/> Praktik Kerja Lapangan
            </h1>

            <!-- Subheading -->
            <p class="text-lg text-gray-200 mb-10 max-w-2xl mx-auto drop-shadow">
                Sistem Informasi Praktik Kerja Lapangan (SIM PKL) memudahkan mahasiswa, dosen, dan mitra instansi dalam mengelola siklus magang secara terintegrasi.
            </p>

            <!-- Buttons -->
            <div class="flex flex-col sm:flex-row items-center justify-center space-y-4 sm:space-y-0 sm:space-x-4 mb-12">
                <a href="{{ route('login') }}" class="bg-undhari-yellow hover:bg-yellow-500 text-gray-900 font-bold px-8 py-3.5 rounded flex items-center transition w-full sm:w-auto justify-center">
                    Masuk ke Portal SIM PKL
                </a>
            </div>

        </div>
    </section>

    <!-- Portal Dashboard Section -->
    <section id="portal" class="py-20 bg-gray-50 dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="flex justify-between items-end mb-12 relative">
                <div>
                    <h2 class="text-2xl font-semibold text-undhari-red dark:text-red-400 mb-2">Portal Dashboard</h2>
                    <p class="text-gray-500 dark:text-gray-400">Pilih kategori akses sesuai dengan profil Anda di Universitas Dharmas Indonesia.</p>
                </div>
                <div class="hidden md:block w-32 h-1 bg-undhari-yellow absolute right-0 bottom-1"></div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Mahasiswa -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-8 flex flex-col h-full relative overflow-hidden group transition-colors duration-300">
                    <div class="absolute right-[-20px] top-4 opacity-5 pointer-events-none group-hover:scale-110 transition-transform dark:text-white">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path d="M10.394 2.08a1 1 0 00-.788 0l-7 3a1 1 0 000 1.84L5.25 8.051a.999.999 0 01.356-.257l4-1.714a1 1 0 11.788 1.838L7.667 9.088l1.94.831a1 1 0 00.787 0l7-3a1 1 0 000-1.838l-7-3zM3.31 9.397L5 10.12v4.102a8.969 8.969 0 00-1.05-.174 1 1 0 01-.89-.89 11.115 11.115 0 01.25-3.762zM9.3 16.573A9.026 9.026 0 007 14.935v-3.957l1.818.78a3 3 0 002.364 0l5.508-2.361a11.026 11.026 0 01.25 3.762 1 1 0 01-.89.89 8.968 8.968 0 00-5.35 2.524 1 1 0 01-1.4 0zM6 18a1 1 0 001-1v-2.065a8.935 8.935 0 00-2-.712V17a1 1 0 001 1z"></path></svg>
                    </div>
                    <div class="w-12 h-12 bg-red-50 dark:bg-gray-800 text-undhari-red dark:text-red-400 rounded-lg flex items-center justify-center mb-6 border border-transparent dark:border-gray-700">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path d="M9 6a3 3 0 11-6 0 3 3 0 016 0zM17 6a3 3 0 11-6 0 3 3 0 016 0zM12.93 17c.046-.327.07-.66.07-1a6.97 6.97 0 00-1.5-4.33A5 5 0 0119 16v1h-6.07zM6 11a5 5 0 015 5v1H1v-1a5 5 0 015-5z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">Mahasiswa</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-8 flex-grow leading-relaxed">
                        Akses untuk pendaftaran PKL, upload laporan harian, logbook, dan pengunduhan berkas administrasi.
                    </p>
                    <a href="{{ route('login') }}" class="mt-auto border border-undhari-red dark:border-red-500 text-undhari-red dark:text-red-400 text-sm font-semibold py-3 flex items-center justify-center hover:bg-red-50 dark:hover:bg-gray-800 transition w-full">
                        PORTAL MAHASISWA
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>

                <!-- Dosen Pembimbing -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-8 flex flex-col h-full relative overflow-hidden group transition-colors duration-300">
                    <div class="absolute right-[-20px] top-4 opacity-5 pointer-events-none group-hover:scale-110 transition-transform dark:text-white">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="w-12 h-12 bg-red-50 dark:bg-gray-800 text-undhari-red dark:text-red-400 rounded-lg flex items-center justify-center mb-6 border border-transparent dark:border-gray-700">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">Dosen Pembimbing</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-8 flex-grow leading-relaxed">
                        Pemantauan logbook mahasiswa bimbingan, validasi laporan, dan penilaian akhir praktik lapangan.
                    </p>
                    <a href="{{ route('login') }}" class="mt-auto border border-undhari-red dark:border-red-500 text-undhari-red dark:text-red-400 text-sm font-semibold py-3 flex items-center justify-center hover:bg-red-50 dark:hover:bg-gray-800 transition w-full">
                        PORTAL DOSEN
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>

                <!-- Instansi Mitra -->
                <div class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-700 p-8 flex flex-col h-full relative overflow-hidden group transition-colors duration-300">
                    <div class="absolute right-[-20px] top-4 opacity-5 pointer-events-none group-hover:scale-110 transition-transform dark:text-white">
                        <svg class="w-48 h-48" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <div class="w-12 h-12 bg-red-50 dark:bg-gray-800 text-undhari-red dark:text-red-400 rounded-lg flex items-center justify-center mb-6 border border-transparent dark:border-gray-700">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h8a2 2 0 012 2v12a1 1 0 110 2h-3a1 1 0 01-1-1v-2a1 1 0 00-1-1H9a1 1 0 00-1 1v2a1 1 0 01-1 1H4a1 1 0 110-2V4zm3 1h2v2H7V5zm2 4H7v2h2V9zm2-4h2v2h-2V5zm2 4h-2v2h2V9z" clip-rule="evenodd"></path></svg>
                    </div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-3">Instansi Mitra</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm mb-8 flex-grow leading-relaxed">
                        Kelola profil instansi, konfirmasi penerimaan mahasiswa, dan penilaian kinerja dari pihak lapangan.
                    </p>
                    <a href="{{ route('login') }}" class="mt-auto border border-undhari-red dark:border-red-500 text-undhari-red dark:text-red-400 text-sm font-semibold py-3 flex items-center justify-center hover:bg-red-50 dark:hover:bg-gray-800 transition w-full">
                        PORTAL INSTANSI
                        <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="relative bg-[#242c3d] dark:bg-gray-950 text-white pt-16 transition-colors duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="border-t border-undhari-red dark:border-red-900 border-4 w-full absolute top-0 left-0 right-0 h-1 bg-undhari-red dark:bg-red-900"></div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-10 mb-12">
                <!-- Col 1 -->
                <div>
                    <div class="flex items-center space-x-3 mb-6">
                        <div class="text-white">
                            <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"></path><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path></svg>
                        </div>
                        <div class="flex flex-col">
                            <span class="font-bold text-lg leading-tight">SIM PKL</span>
                            <span class="text-xs text-gray-400 font-medium">UNDHARI</span>
                        </div>
                    </div>
                    <p class="text-gray-400 text-sm mb-6 leading-relaxed">
                        Jl. Lintas Sumatera KM. 18, Koto Baru, Dharmasraya, Sumatera Barat, Indonesia.
                    </p>
                </div>

                <!-- Col 2 -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">NAVIGASI</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">Beranda</a></li>
                        <li><a href="https://undhari.ac.id/web/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">Daftar Mitra PKL</a></li>
                        <li><a href="https://undhari.ac.id/web/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">Hubungi Kami</a></li>
                    </ul>
                </div>

                <!-- Col 3 -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">AKSES PORTAL</h4>
                    <ul class="space-y-3">
                        <li><a href="https://siakad.undhari.ac.id/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">SIAKAD</a></li>
                        <li><a href="https://elearning.undhari.ac.id/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">E-Learning</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors text-sm">SIM PKL Online</a></li>
                        <li><a href="https://repository.undhari.ac.id/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">Repository</a></li>
                        <li><a href="https://library.undhari.ac.id/" target="_blank" class="text-gray-400 hover:text-white transition-colors text-sm">Library Portal</a></li>
                    </ul>
                </div>

                <!-- Col 4 -->
                <div>
                    <h4 class="text-white font-bold mb-6 uppercase tracking-wider text-sm">DUKUNGAN TEKNOLOGI</h4>
                    <p class="text-gray-400 text-sm mb-4">Kami siap membantu kendala teknis Anda terkait sistem informasi.</p>
                    <div class="bg-white/5 border border-white/10 p-4 rounded mt-4">
                        <span class="text-gray-500 text-xs block mb-1">Helpdesk Email</span>
                        <a href="mailto:it@undhari.ac.id" class="text-undhari-yellow font-medium hover:underline">it@undhari.ac.id</a>
                    </div>
                </div>
            </div>

            <div class="border-t border-gray-800 py-6 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-sm">
                    &copy; {{ date('Y') }} tugasakhirabel. All Rights Reserved.
                </p>
                <div class="flex gap-6 text-sm text-gray-500">
                    <a href="https://undhari.ac.id/web/" target="_blank" class="hover:text-white transition-colors">Privacy Policy</a>
                    <a href="https://undhari.ac.id/web/" target="_blank" class="hover:text-white transition-colors">Terms of Service</a>
                </div>
            </div>
        </div>
    </footer>

</body>
</html>
