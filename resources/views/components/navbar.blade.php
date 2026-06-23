<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 bg-white shadow-md py-4 px-8 md:px-12 flex items-center justify-between">
    
    <div class="flex items-center">
        <img id="nav-logo" src="{{ asset('img/logo-ceraken.png') }}" alt="Ceraken Logo" class="h-8 w-auto transition-all duration-300">
    </div>

    {{-- Menu hanya tampil jika BELUM login --}}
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

    <div class="hidden md:flex items-center">
        @auth
            {{-- Tampil jika sudah login --}}
            <form action="{{ route('logout') }}" method="POST" class="inline">
                @csrf
                <button type="submit" id="nav-btn" class="bg-[#521A1A] text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-red-600 transition-all duration-300 shadow-md">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            {{-- Tampil jika belum login --}}
            <a id="nav-btn" href="/login" class="bg-[#521A1A] text-white px-8 py-3 rounded-full text-xs font-bold uppercase tracking-wider hover:bg-[#FFD700] hover:text-[#521A1A] transition-all duration-300 shadow-md">
                Login
            </a>
        @endguest
    </div>

</nav>