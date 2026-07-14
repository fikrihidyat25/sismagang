<x-guest-layout>
    <div class="w-full max-w-md">
        <div class="mb-10 text-center text-white">
            <svg class="mx-auto w-16 h-16 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
            <h1 class="text-3xl font-bold tracking-widest">SIM PKL</h1>
        </div>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-green-400 text-center" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-5">
            @csrf

            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <input id="username" class="block w-full pl-12 pr-4 py-3 bg-white/20 border border-white/30 rounded-full text-white placeholder-gray-300 focus:bg-white/30 focus:border-white/50 focus:ring-0 backdrop-blur-sm transition-all" type="text" name="username" :value="old('username')" placeholder="Username / NIM / NIDN" required autofocus />
                <x-input-error :messages="$errors->get('username')" class="mt-2 text-red-400" />
            </div>

            <!-- Password -->
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                    <svg class="h-5 w-5 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" /></svg>
                </div>
                <input id="password" class="block w-full pl-12 pr-4 py-3 bg-white/20 border border-white/30 rounded-full text-white placeholder-gray-300 focus:bg-white/30 focus:border-white/50 focus:ring-0 backdrop-blur-sm transition-all"
                                type="password"
                                name="password"
                                placeholder="Password"
                                required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-400" />
            </div>

            <button type="submit" class="w-full bg-[#ff5a6e] hover:bg-[#ff4057] text-white font-bold py-3 mt-2 rounded-full tracking-wider transition-colors shadow-lg">
                GET STARTED
            </button>
            
            <div class="flex items-center text-sm text-gray-300 mt-2 px-2">
                <label class="flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded border-white/30 bg-white/20 text-[#ff5a6e] focus:ring-[#ff5a6e] focus:ring-offset-0 focus:ring-offset-transparent">
                    <span>Keep Logged In</span>
                </label>
            </div>
        </form>
    </div>
</x-guest-layout>
