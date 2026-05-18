<nav id="navbar" class="fixed top-0 w-full z-50 transition-all duration-500 bg-transparent py-6 px-6 md:px-12 flex items-center justify-between">
    <div class="flex items-center">
        <img id="nav-logo" src="{{ asset('img/logo-ceraken.png') }}" alt="Ceraken Logo" class="h-10 w-auto transition-all duration-300">
    </div>

    <div class="hidden md:flex items-center space-x-10">
        @php
            $menu = [['name' => 'Home', 'url' => '/'], ['name' => 'Kebudayaan', 'url' => '/kebudayaan'], ['name' => 'Tentang', 'url' => '/tentang'], ['name' => 'Kontak', 'url' => '/kontak']];
        @endphp
        @foreach($menu as $item)
            <a href="{{ $item['url'] }}" class="nav-link text-sm font-medium text-[#521A1A] transition-colors duration-300 uppercase tracking-widest hover:text-[#FFD700]">
                {{ $item['name'] }}
            </a>
        @endforeach
    </div>

    <div class="hidden md:flex items-center">
        <a id="nav-btn" href="/login" class="bg-white text-[#521A1A] px-8 py-2.5 rounded-full text-sm font-semibold hover:bg-[#FFD700] transition-all duration-300 shadow-lg">
            Login
        </a>
    </div>
</nav>

<script>
    window.addEventListener('scroll', function() {
        const navbar = document.getElementById('navbar');
        const navLinks = document.querySelectorAll('.nav-link');
        const navBtn = document.getElementById('nav-btn');
        
        if (window.scrollY > 50) {
            // Gaya saat di-scroll (Background Putih)
            navbar.classList.add('bg-white', 'shadow-md', 'py-3');
            navbar.classList.remove('bg-transparent', 'py-6');
            
            navLinks.forEach(link => link.classList.replace('text-white', 'text-gray-600'));
            navBtn.classList.replace('bg-white', 'bg-[#521A1A]');
            navBtn.classList.replace('text-[#521A1A]', 'text-white');
        } else {
            // Gaya saat di posisi paling atas (Transparan)
            navbar.classList.remove('bg-white', 'shadow-md', 'py-3');
            navbar.classList.add('bg-transparent', 'py-6');
            
            navLinks.forEach(link => link.classList.replace('text-gray-600', 'text-white'));
            navBtn.classList.replace('bg-[#521A1A]', 'bg-white');
            navBtn.classList.replace('text-white', 'text-[#521A1A]');
        }
    });
</script>