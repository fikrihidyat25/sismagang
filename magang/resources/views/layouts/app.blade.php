<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIM PKL') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script>
            // On page load or when changing themes, best to add inline in `head` to avoid FOUC
            if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            } else {
                document.documentElement.classList.remove('dark');
            }
        </script>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-gray-900 dark:bg-black dark:text-gray-100 transition-colors duration-300">
        <div x-data="{ sidebarOpen: false }" class="flex min-h-screen flex-col md:flex-row relative">
            <!-- Sidebar -->
            <aside :class="sidebarOpen ? 'block absolute z-20 h-full' : 'hidden md:flex'" class="w-64 bg-white dark:bg-gray-800 border-r border-gray-300 dark:border-gray-700 flex-shrink-0 flex-col min-h-screen transition-colors duration-300">
                <!-- Header/Brand Area -->
                <div class="h-16 bg-undhari-maroon text-white flex items-center px-6">
                    <svg class="w-8 h-8 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                    </svg>
                    <div>
                        <h2 class="text-lg font-bold leading-tight">SIM PKL</h2>
                        <div class="text-xs text-white/80 uppercase tracking-widest">UNDHARI</div>
                    </div>
                </div>
                
                <nav class="flex-1 px-4 py-6 space-y-1 overflow-y-auto text-sm font-medium">
                    @if (auth()->check())
                        {{-- Menu Admin --}}
                        @if (auth()->user()->role === 'admin')
                            <!-- MAIN MENU -->
                            <div class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-2 mt-4 px-3">Main Menu</div>
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dashboard') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                Dashboard
                            </a>

                            <!-- DATA MASTER -->
                            <div class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-2 mt-6 px-3">Data Master</div>
                            <a href="{{ route('admin.mahasiswa.index') }}" class="{{ request()->routeIs('admin.mahasiswa.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.mahasiswa.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                Data Mahasiswa
                            </a>
                            <a href="{{ route('admin.dosen.index') }}" class="{{ request()->routeIs('admin.dosen.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.dosen.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                                Data Dosen
                            </a>
                            <a href="{{ route('admin.tempat-pkl.index') }}" class="{{ request()->routeIs('admin.tempat-pkl.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.tempat-pkl.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" /></svg>
                                Tempat PKL
                            </a>

                            <!-- SISTEM -->
                            <div class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-2 mt-6 px-3">Sistem</div>
                            <a href="{{ route('admin.pengajuan.index') }}" class="{{ request()->routeIs('admin.pengajuan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.pengajuan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Verifikasi Pengajuan
                            </a>
                            
                            <!-- MONITORING -->
                            <div class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-2 mt-6 px-3">Monitoring</div>
                            <a href="{{ route('admin.logbook.index') }}" class="{{ request()->routeIs('admin.logbook.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.logbook.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                                Monitoring Logbook
                            </a>
                            <a href="{{ route('admin.bimbingan.index') }}" class="{{ request()->routeIs('admin.bimbingan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.bimbingan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                Monitoring Bimbingan
                            </a>
                            
                            <!-- LAPORAN -->
                            <div class="text-xs font-bold text-gray-500 tracking-wider uppercase mb-2 mt-6 px-3">Laporan</div>
                            <a href="{{ route('admin.nilai.index') }}" class="{{ request()->routeIs('admin.nilai.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('admin.nilai.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Manajemen Nilai
                            </a>

                        {{-- Menu Mahasiswa --}}
                        @elseif (auth()->user()->role === 'mahasiswa')
                            <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.dashboard') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('mahasiswa.pengajuan.index') }}" class="{{ request()->routeIs('mahasiswa.pengajuan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.pengajuan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Pengajuan PKL
                            </a>
                            <a href="{{ route('mahasiswa.dokumen.index') }}" class="{{ request()->routeIs('mahasiswa.dokumen.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.dokumen.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" /></svg>
                                Dokumen PKL
                            </a>
                            <a href="{{ route('mahasiswa.laporan.index') }}" class="{{ request()->routeIs('mahasiswa.laporan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.laporan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Laporan PKL
                            </a>
                            <a href="{{ route('mahasiswa.logbook.index') }}" class="{{ request()->routeIs('mahasiswa.logbook.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.logbook.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                                Logbook Harian
                            </a>
                            <a href="{{ route('mahasiswa.bimbingan.index') }}" class="{{ request()->routeIs('mahasiswa.bimbingan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.bimbingan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" /></svg>
                                Bimbingan
                            </a>
                            <a href="{{ route('mahasiswa.nilai.index') }}" class="{{ request()->routeIs('mahasiswa.nilai.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('mahasiswa.nilai.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Nilai Akhir
                            </a>

                        {{-- Menu Dosen --}}
                        @elseif (auth()->user()->role === 'dosen')
                            <a href="{{ route('dosen.dashboard') }}" class="{{ request()->routeIs('dosen.dashboard') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.dashboard') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" /></svg>
                                Dashboard
                            </a>
                            <a href="{{ route('dosen.mahasiswa.index') }}" class="{{ request()->routeIs('dosen.mahasiswa.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.mahasiswa.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" /></svg>
                                Daftar Mahasiswa
                            </a>
                            <a href="{{ route('dosen.bimbingan.index') }}" class="{{ request()->routeIs('dosen.bimbingan.index') || request()->routeIs('dosen.bimbingan.update') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.bimbingan.index') || request()->routeIs('dosen.bimbingan.update') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Persetujuan Bimbingan
                            </a>
                            <a href="{{ route('dosen.logbook.index') }}" class="{{ request()->routeIs('dosen.logbook.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.logbook.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15a2.25 2.25 0 012.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                                Monitoring Logbook
                            </a>
                            <a href="{{ route('dosen.nilai.index') }}" class="{{ request()->routeIs('dosen.nilai.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.nilai.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Penilaian
                            </a>
                            <a href="{{ route('dosen.laporan.index') }}" class="{{ request()->routeIs('dosen.laporan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.laporan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
                                Review Laporan
                            </a>
                            <a href="{{ route('dosen.riwayat-bimbingan.index') }}" class="{{ request()->routeIs('dosen.riwayat-bimbingan.*') ? 'bg-red-50 dark:bg-red-900/10 text-undhari-maroon border-l-4 border-undhari-maroon hover:bg-red-200 dark:hover:bg-red-900/30' : 'text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700/50 hover:text-gray-900 dark:hover:text-white border-l-4 border-transparent' }} flex items-center px-3 py-2 rounded-r-md transition-colors">
                                <svg class="mr-3 h-5 w-5 {{ request()->routeIs('dosen.riwayat-bimbingan.*') ? 'text-undhari-maroon' : 'text-gray-400 dark:text-gray-400' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                                Riwayat Bimbingan
                            </a>
                        @endif
                    @endif
                </nav>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col w-full">
                <!-- Header -->
                <header class="bg-white dark:bg-gray-800 h-16 border-b border-gray-300 dark:border-gray-700 flex justify-between items-center px-6 sticky top-0 z-10 w-full transition-colors duration-300">
                    <!-- Hamburger / Sidebar Toggle -->
                    <button @click="sidebarOpen = !sidebarOpen" class="text-gray-500 hover:text-gray-700 focus:outline-none md:hidden">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                    
                    <div class="hidden md:block">
                        @isset($header)
                            {{ $header }}
                        @endisset
                    </div>

                    <!-- Right Section -->
                    <div class="flex items-center gap-5 ml-auto">
                        <!-- Dark Mode Toggle (Liquid Glass) -->
                        <button 
                            x-data="{ isDark: document.documentElement.classList.contains('dark') }"
                            @click="isDark = !isDark; isDark ? document.documentElement.classList.add('dark') : document.documentElement.classList.remove('dark'); localStorage.setItem('theme', isDark ? 'dark' : 'light')"
                            class="relative inline-flex h-8 w-16 items-center rounded-full transition-colors duration-300 focus:outline-none shadow-[inset_0_2px_4px_rgba(0,0,0,0.1),_0_1px_2px_rgba(255,255,255,0.4)] border border-white/20 overflow-hidden"
                            :class="isDark ? 'bg-black/50 backdrop-blur-md' : 'bg-white/40 backdrop-blur-md'"
                        >
                            <!-- Glass Gradient Overlay -->
                            <div class="absolute inset-0 opacity-50 transition-opacity duration-300 pointer-events-none" :class="isDark ? 'bg-gradient-to-tr from-blue-900/40 to-purple-900/40' : 'bg-gradient-to-tr from-pink-200/40 to-blue-200/40'"></div>
                            <div class="absolute inset-0 shadow-[inset_0_1px_1px_rgba(255,255,255,0.2)] pointer-events-none rounded-full"></div>
                            
                            <!-- Knob -->
                            <span
                                class="inline-block h-6 w-6 transform rounded-full bg-white shadow-lg ring-0 transition duration-300 ease-in-out flex items-center justify-center z-10 border border-white/50"
                                :class="isDark ? 'translate-x-9 bg-gradient-to-br from-gray-700 to-gray-900 border-gray-600' : 'translate-x-1 bg-gradient-to-br from-white to-gray-100'"
                            >
                                <svg x-show="!isDark" class="h-3.5 w-3.5 text-orange-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 2a1 1 0 011 1v1a1 1 0 11-2 0V3a1 1 0 011-1zm4 8a4 4 0 11-8 0 4 4 0 018 0zm-.464 4.95l.707.707a1 1 0 001.414-1.414l-.707-.707a1 1 0 00-1.414 1.414zm2.12-10.607a1 1 0 010 1.414l-.706.707a1 1 0 11-1.414-1.414l.707-.707a1 1 0 011.414 0zM17 11a1 1 0 100-2h-1a1 1 0 100 2h1zm-7 4a1 1 0 011 1v1a1 1 0 11-2 0v-1a1 1 0 011-1zM5.05 6.464A1 1 0 106.465 5.05l-.708-.707a1 1 0 00-1.414 1.414l.707.707zm1.414 8.486l-.707.707a1 1 0 01-1.414-1.414l.707-.707a1 1 0 011.414 1.414zM4 11a1 1 0 100-2H3a1 1 0 000 2h1z" clip-rule="evenodd" />
                                </svg>
                                <svg x-show="isDark" style="display: none;" class="h-3.5 w-3.5 text-blue-300" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z" />
                                </svg>
                            </span>
                        </button>

                        <!-- User Menu Dropdown -->
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" @click.away="open = false" class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white focus:outline-none transition-colors">
                                <span>{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</span>
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                        <div x-show="open" style="display: none;" class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm overflow-hidden z-30 transition-colors duration-300">
                            <a href="{{ route('profile.edit') }}" class="flex items-center px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-gray-900 dark:hover:text-white border-b border-gray-100 dark:border-gray-700">
                                <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                                Profile
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="flex items-center w-full text-left px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-red-50 dark:hover:bg-red-900/50 hover:text-red-600 dark:hover:text-red-400 transition-colors group">
                                    <svg class="mr-2 h-4 w-4 group-hover:text-red-600 dark:group-hover:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 p-6 md:p-8 dark:bg-black transition-colors duration-300">
                    {{ $slot }}
                </main>
            </div>
        </div>
    </body>
</html>
