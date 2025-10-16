<header class="bg-customBlue text-white p-4 flex justify-between items-center">
    <button onclick="toggleSidebar()" class="bg-customBlue px-4 py-2 rounded focus:outline-none">
        <i class="fas fa-bars"></i>
    </button>

    <div class="mr-5 relative">
        <button onclick="toggleUserDropdown()" class="flex items-center space-x-2 focus:outline-none">
            <img src="{{ Auth::user()->foto ? asset('storage/' . Auth::user()->foto) : 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name) }}" 
             class="h-12 w-12 rounded-full" alt="User Avatar">
        </button>

        <div id="userDropdown" 
            class="absolute right-0 mt-2 w-64 bg-white rounded-md shadow-lg py-3 px-4 text-gray-700 hidden z-50">
            
            {{-- Info Pengguna --}}
            <div class="text-sm space-y-1.5 mb-2 overflow-hidden">
                <div class="font-semibold text-base leading-tight truncate">{{ auth()->user()->name }}</div>
                <div class="text-xs text-gray-600 break-words">{{ auth()->user()->email }}</div>
                <div class="text-xs text-gray-600 capitalize">{{ auth()->user()->role }}</div>
            </div>

            <div class="border-t border-gray-200 my-2"></div>

            {{-- Link Profil --}}
            <a href="{{ route('profile.show', auth()->user()->id) }}" 
            class="block py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">
                <i class="fas fa-user mr-2"></i> Profil
            </a>

            <div class="border-t border-gray-200 my-2"></div>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
            @csrf
                <button type="submit" 
                        class="w-full text-left py-2 text-sm text-gray-700 hover:bg-gray-100 rounded-md transition">
                    <i class="fas fa-sign-out-alt mr-2"></i> Keluar Akun
                </button>
            </form>
        </div>
    </div>
</header>
