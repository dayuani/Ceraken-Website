<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 bg-transparent py-6 px-6 md:px-12 flex items-center justify-between">
    <div class="flex items-center">
        <img id="nav-logo" src="{{ asset('img/logo-ceraken.png') }}" alt="Ceraken Logo" class="h-10 w-auto transition-all duration-300">
    </div>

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
        
        {{-- Menu Khusus Admin --}}
        <a href="{{ route('admin.dashboard') }}" class="nav-link text-sm font-bold text-[#521A1A] transition-colors duration-300 uppercase tracking-widest hover:text-[#FFD700]">
            Dashboard
        </a>
    </div>

    <div class="hidden md:flex items-center gap-4">
        <span class="text-sm font-medium text-stone-600 hidden lg:inline">
            Hai, {{ Auth::user()->name ?? 'Admin' }}
        </span>
        
        <a id="nav-btn" href="{{ route('logout') }}" 
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();" 
           class="bg-red-700 text-white px-8 py-2.5 rounded-full text-sm font-semibold hover:bg-red-800 transition-all duration-300 shadow-lg">
            Logout
        </a>

        {{-- Form Logout POST --}}
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>
    </div>
</nav>

<script>
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        const navLinks = document.querySelectorAll('.nav-link');
        const navBtn = document.getElementById('nav-btn');
        
        if (window.scrollY > 50) {
            navbar.classList.add('bg-white', 'shadow-md', 'py-3');
            navbar.classList.remove('bg-transparent', 'py-6');
            navLinks.forEach(link => link.classList.replace('text-white', 'text-gray-600'));
        } else {
            navbar.classList.remove('bg-white', 'shadow-md', 'py-3');
            navbar.classList.add('bg-transparent', 'py-6');
            navLinks.forEach(link => link.classList.replace('text-gray-600', 'text-white'));
        }
    });
</script>