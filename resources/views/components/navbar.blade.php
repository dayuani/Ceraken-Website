<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 bg-white shadow-md py-4 px-8 md:px-12">
    
    <div class="flex items-center justify-between">
        {{-- Logo --}}
        <div class="flex items-center">
            <img id="nav-logo" src="{{ asset('img/logo-ceraken.png') }}" alt="Ceraken Logo" class="h-8 w-auto transition-all duration-300">
        </div>

        {{-- Menu Desktop (Hanya tampil jika BELUM login) --}}
        @guest
        <div class="hidden md:flex items-center space-x-8">
            @php
                $menu = [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Kebudayaan', 'url' => '/kebudayaan'],
                    ['name' => 'Tentang', 'url' => '/tentang'],
                    ['name' => 'Kontak', 'url' => '/kontak']
                ];
            @endphp

            @foreach($menu as $item)
                <a href="{{ $item['url'] }}" class="nav-link text-xs font-semibold text-[#521A1A] transition-colors duration-300 uppercase tracking-[0.2em] hover:text-[#FFD700]">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>
        @endguest

        {{-- Tombol Login / Logout Desktop --}}
        <div class="hidden md:flex items-center">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" id="nav-btn" class="bg-[#521A1A] text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-red-600 transition-all duration-300 shadow-md">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a id="nav-btn" href="/login" class="bg-[#521A1A] text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-[#FFD700] hover:text-[#521A1A] transition-all duration-300 shadow-md">
                    Login
                </a>
            @endguest
        </div>

        {{-- Tombol Hamburger (Tampil di Mobile/HP) --}}
        <div class="md:hidden flex items-center">
            <button id="mobile-menu-btn" type="button" class="text-[#521A1A] hover:text-[#FFD700] focus:outline-none p-2 rounded-md transition-colors">
                <!-- Ikon garis 3 (Hamburger) -->
                <svg id="icon-open" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
                <!-- Ikon Silang (Close) -->
                <svg id="icon-close" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    {{-- Menu Dropdown Mobile (Tampil ketika Hamburger diklik) --}}
    <div id="mobile-menu" class="hidden md:hidden pt-4 pb-2 border-t border-gray-100 mt-4 transition-all duration-300">
        @guest
        <div class="flex flex-col space-y-3 mb-4">
            @php
                $menu = [
                    ['name' => 'Home', 'url' => '/'],
                    ['name' => 'Kebudayaan', 'url' => '/kebudayaan'],
                    ['name' => 'Tentang', 'url' => '/tentang'],
                    ['name' => 'Kontak', 'url' => '/kontak']
                ];
            @endphp

            @foreach($menu as $item)
                <a href="{{ $item['url'] }}" class="text-xs font-semibold text-[#521A1A] transition-colors duration-300 uppercase tracking-[0.2em] hover:text-[#FFD700] py-2">
                    {{ $item['name'] }}
                </a>
            @endforeach
        </div>
        @endguest

        <div class="pt-2 border-t border-gray-100">
            @auth
                <form action="{{ route('logout') }}" method="POST" class="w-full">
                    @csrf
                    <button type="submit" class="w-full bg-[#521A1A] text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-red-600 transition-all duration-300 shadow-md text-center">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <a href="/login" class="block w-full text-center bg-[#521A1A] text-white px-6 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-[#FFD700] hover:text-[#521A1A] transition-all duration-300 shadow-md">
                    Login
                </a>
            @endguest
        </div>
    </div>

</nav>

{{-- JavaScript Sederhana untuk Toggle Menu --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const menuBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');

        if (menuBtn) {
            menuBtn.addEventListener('click', function () {
                mobileMenu.classList.toggle('hidden');
                iconOpen.classList.toggle('hidden');
                iconClose.classList.toggle('hidden');
            });
        }
    });
</script>