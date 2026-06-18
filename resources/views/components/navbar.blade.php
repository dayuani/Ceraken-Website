<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 bg-transparent py-6 px-6 md:px-12 flex items-center justify-between">
    
    <div class="flex items-center">
        <img id="nav-logo" src="{{ asset('img/logo-ceraken.png') }}" alt="Ceraken Logo" class="h-10 w-auto transition-all duration-300">
    </div>

    {{-- Menu hanya tampil jika BELUM login --}}
    @guest
    <div class="hidden md:flex items-center space-x-10">
        @php
            $menu = [
                ['name' => 'Home', 'url' => '/'],
                ['name' => 'Kebudayaan', 'url' => '/kebudayaan'],
                ['name' => 'Tentang', 'url' => '/tentang'],
                ['name' => 'Kontak', 'url' => '/kontak']
            ];
        @endphp

        @foreach($menu as $item)
            <a href="{{ $item['url'] }}" class="nav-link text-sm font-medium text-[#521A1A] transition-colors duration-300 uppercase tracking-widest hover:text-[#FFD700]">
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
                <button type="submit" id="nav-btn" class="bg-white text-[#521A1A] px-8 py-2.5 rounded-full text-sm font-semibold hover:bg-red-600 hover:text-white transition-all duration-300 shadow-lg">
                    Logout
                </button>
            </form>
        @endauth

        @guest
            {{-- Tampil jika belum login --}}
            <a id="nav-btn" href="/login" class="bg-white text-[#521A1A] px-8 py-2.5 rounded-full text-sm font-semibold hover:bg-[#FFD700] transition-all duration-300 shadow-lg">
                Login
            </a>
        @endguest
    </div>

</nav>