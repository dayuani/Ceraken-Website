@extends('layouts.app')

@section('content')
<section class="relative h-screen flex flex-col items-center justify-center px-6 overflow-hidden bg-stone-50">
    
    {{-- 1. Gambar Hero sebagai Latar Belakang Utama dengan Opacity Lembut --}}
    <div class="absolute inset-0 z-0 pointer-events-none mix-blend-multiply opacity-20">
        <img src="{{ asset('img/hero-img/hero.png') }}" 
             alt="Pura Ulun Danu Beratan" 
             class="w-full h-full object-cover md:object-contain object-center scale-105 transform transition-transform duration-1000">
    </div>

    {{-- 2. Efek Overlay Pola Titik (Dot Matrix) Bawaan --}}
    <div class="absolute inset-0 z-0 opacity-[0.03] pointer-events-none" 
         style="background-image: radial-gradient(#521A1A 1px, transparent 1px); background-size: 30px 30px;">
    </div>
    
    {{-- 3. Efek Gradasi / Blur Glow --}}
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl z-0 pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl z-0 pointer-events-none"></div>
    
    {{-- 4. Konten Utama (Teks & Form Pencarian) --}}
    <div class="relative z-10 w-full max-w-4xl text-center backdrop-blur-[2px] py-8 rounded-3xl">
        <div class="inline-block px-4 py-1.5 mb-6 bg-[#521A1A]/10 text-[#521A1A] rounded-full text-xs font-bold uppercase tracking-[0.3em]">
            Digital Heritage Archive
        </div>

        <h1 class="text-5xl md:text-7xl font-bold text-gray-900 mb-6 tracking-tight leading-tight dropped-shadow-sm">
            Arsip Digital <br/>
            <span class="text-[#521A1A]">Kebudayaan Bali</span>
        </h1>
        
        <p class="text-base md:text-lg text-stone-700 mb-12 italic font-medium max-w-2xl mx-auto tracking-wide leading-relaxed">
            "Satya Jaya Budaya: Warisan luhur yang terjaga <br class="hidden md:block"/> dalam bingkai digital masa depan."
        </p>

        <form action="{{ url('/search') }}" method="GET" class="relative w-full max-w-xl mx-auto group z-20 shadow-xl rounded-full">
            <input type="text" 
                name="query" 
                placeholder="Cari kebudayaan..." 
                value="{{ request('query') }}"
                class="w-full pl-6 pr-24 py-4 rounded-full border border-stone-200 outline-none focus:border-[#521A1A] focus:ring-4 focus:ring-[#521A1A]/5 transition-all font-medium text-stone-800 placeholder-stone-400">
            
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 z-30 bg-[#521A1A] text-white hover:bg-[#3d1313] px-5 py-2.5 rounded-full transition-all flex items-center gap-1 text-sm font-semibold shadow-md active:scale-95">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </form>
    </div>
</section>

{{-- <section id="kategori" class="py-24 bg-stone-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <span class="text-xs font-bold text-[#521A1A] uppercase tracking-[0.3em] block mb-4">
                Eksplorasi Budaya
            </span>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-950 uppercase tracking-[0.15em] mb-6 leading-tight">
                Kategori Kebudayaan
            </h2>
            <div class="w-16 h-1 bg-[#521A1A] mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-16">
            
            @foreach(['Tari Bali', 'Lagu Bali', 'Hari Raya'] as $kategori)
            <div class="group relative aspect-[4/5] overflow-hidden rounded-[30px] cursor-pointer">
                <div class="absolute inset-0 bg-stone-200 transition-transform duration-700 group-hover:scale-110">
                    <img src="{{ asset('img/tari-bali.png') }}" class="w-full h-full object-cover opacity-90 group-hover:opacity-100 transition-opacity">
                </div>
                
                <div class="absolute inset-0 bg-gradient-to-t from-[#521A1A]/90 via-[#521A1A]/20 to-transparent"></div>
                
                <div class="absolute bottom-0 left-0 w-full p-8 text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] opacity-80 mb-2 block">Kategori</span>
                    <h3 class="text-2xl font-bold tracking-wide mb-4">{{ $kategori }}</h3>
                    <div class="flex items-center text-sm font-semibold border-b-2 border-transparent group-hover:border-white w-max pb-1 transition-all">
                        Selengkapnya <span class="ml-2">→</span>
                    </div>
                </div>
            </div>
            @endforeach
            
        </div>

        <div class="text-center">
            <a href="/kebudayaan" 
               class="inline-block px-12 py-4 border-2 border-[#521A1A] text-[#521A1A] font-bold rounded-full hover:bg-[#521A1A] hover:text-white transition-all duration-300 uppercase tracking-widest text-sm shadow-xl shadow-[#521A1A]/10">
                Lihat Semua Koleksi
            </a>
        </div>
    </div>
</section> --}}

<section id="tentang-budaya" class="py-24 bg-stone-50 border-t border-stone-200/60 relative overflow-hidden">
    {{-- Dekorasi Latar Belakang Minimalis --}}
    <div class="absolute top-0 right-0 w-96 h-96 bg-stone-100 rounded-full blur-3xl opacity-60 -z-10"></div>
    <div class="absolute bottom-0 left-0 w-96 h-96 bg-stone-100 rounded-full blur-3xl opacity-60 -z-10"></div>

    <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-center">
            
            {{-- KOLOM KIRI: Visualisasi Gambar Budaya --}}
            <div class="lg:col-span-5 relative">
                {{-- Bingkai Gambar Utama --}}
                <div class="relative aspect-[4/5] rounded-[40px] overflow-hidden shadow-2xl border border-stone-200/40 group">
                    <img src="{{ asset('img/hero-img/sec-2.jpg') }}" 
                         class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out" 
                         alt="Kebudayaan Bali">
                    {{-- Overlay Gradasi Halus --}}
                    <div class="absolute inset-0 bg-gradient-to-t from-[#521A1A]/30 via-transparent to-transparent"></div>
                </div>

                {{-- Aksen Tambahan Kecil (Efek Floating Card) --}}
                <div class="absolute -bottom-6 -right-6 bg-white p-5 rounded-2xl shadow-xl border border-stone-100 hidden sm:flex items-center gap-4 max-w-xs animate-bounce-slow">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center text-amber-700">
                        ✨
                    </div>
                    <div>
                        <h4 class="text-xs font-bold text-stone-900 uppercase tracking-wide">Tri Hita Karana</h4>
                        <p class="text-[11px] text-stone-500 mt-0.5 leading-relaxed">Harmoni alam, manusia, dan spiritual.</p>
                    </div>
                </div>
            </div>

            {{-- KOLOM KANAN: Narasi & Deskripsi Budaya --}}
            <div class="lg:col-span-7 space-y-8">
                <div class="space-y-4">
                    <span class="text-xs font-bold text-[#521A1A] uppercase tracking-[0.3em] block">
                        Warisan Leluhur
                    </span>
                    <h2 class="text-3xl md:text-4xl font-extrabold text-stone-950 uppercase tracking-wide leading-tight">
                        Nafas Peradaban <br><span class="text-[#521A1A]">Kebudayaan Bali</span>
                    </h2>
                    <div class="w-16 h-1 bg-[#521A1A] rounded-full mt-2"></div>
                </div>

                <div class="text-stone-700 text-sm md:text-base leading-relaxed space-y-6 font-medium text-justify">
                    <p>
                        Kebudayaan Bali merupakan untaian mahakarya yang lahir dari keselarasan hidup, spiritualitas mendalam, dan penghormatan tinggi terhadap alam semesta. Berakar kuat pada filosofi kuno adat istiadat setempat, setiap elemen kehidupan di pulau ini—mulai dari gemulainya gerak tari, magisnya alunan tabuh, hingga sakralnya manuskrip tradisi—merupakan bentuk persembahan yang tulus.
                    </p>
                    <p>
                        Sistem adat dan ritus keagamaan yang terjaga selama berabad-abad bukan sekadar menjadi identitas, melainkan jiwa yang terus menghidupkan interaksi sosial masyarakat. Melalui pelestarian digital ini, lembaran sejarah, adat, kesenian, dan kearifan lokal Bali dirajut kembali agar tetap abadi dan memandu generasi mendatang.
                    </p>
                </div>

                {{-- Highlight Point Indikator Keunikan --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-4">
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#521A1A]/10 flex items-center justify-center text-[#521A1A] mt-0.5 text-xs font-bold">✓</div>
                        <p class="text-xs font-bold text-stone-800 uppercase tracking-wide">Tradisi & Ritus Sakral</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#521A1A]/10 flex items-center justify-center text-[#521A1A] mt-0.5 text-xs font-bold">✓</div>
                        <p class="text-xs font-bold text-stone-800 uppercase tracking-wide">Seni Pertunjukan Autentik</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#521A1A]/10 flex items-center justify-center text-[#521A1A] mt-0.5 text-xs font-bold">✓</div>
                        <p class="text-xs font-bold text-stone-800 uppercase tracking-wide">Arsip & Manuskrip Kuno</p>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-5 h-5 rounded-full bg-[#521A1A]/10 flex items-center justify-center text-[#521A1A] mt-0.5 text-xs font-bold">✓</div>
                        <p class="text-xs font-bold text-stone-800 uppercase tracking-wide">Sistem Sosial Adat Berkelanjutan</p>
                    </div>
                </div>

                {{-- Tombol Aksi Menuju Penjelajahan --}}
                <div class="pt-6">
                    <a href="/kebudayaan" 
                       class="inline-flex items-center gap-3 px-10 py-4 bg-[#521A1A] text-white font-bold rounded-full hover:bg-stone-950 transition-all duration-300 uppercase tracking-widest text-xs shadow-xl shadow-[#521A1A]/20 group">
                        <span>Jelajahi Arsip Koleksi</span>
                        <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>


<section id="pelestarian" class="py-24 bg-white relative overflow-hidden">
    {{-- Decorative Background Glow --}}
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-8 grid md:grid-cols-2 gap-16 items-center">
        
        {{-- Image Canvas Area --}}
        <div class="relative group p-4">
            {{-- Aesthetic Background Accent Frame --}}
            <div class="absolute inset-0 bg-[#521A1A] rounded-[32px] rotate-3 transition-transform duration-500 group-hover:rotate-6"></div>
            
            {{-- Main Culture Image --}}
            <img src="{{ asset('img/hero-img/sec-3.jpg') }}" 
                 class="relative z-10 w-full aspect-[4/5] object-cover rounded-[32px] shadow-2xl transition-transform duration-500 group-hover:scale-[1.02]" 
                 alt="Pelestarian Budaya Ngaben Bali">
        </div>

        {{-- Content Area --}}
        <div class="space-y-8">
            <div class="inline-block px-4 py-2 bg-[#521A1A]/10 text-[#521A1A] font-bold text-xs uppercase tracking-[0.25em] rounded-full">
                Mengapa Harus Melestarikan?
            </div>
            
            <h2 class="text-3xl md:text-4xl lg:text-5xl font-extrabold text-gray-950 leading-tight tracking-wide uppercase">
                Menjaga Jati Diri <br/>
                <span class="text-[#521A1A]">Warisan Leluhur</span>
            </h2>
            
            <p class="text-base md:text-lg text-stone-600 leading-relaxed italic border-l-4 border-[#521A1A]/30 pl-4">
                "Budaya bukan sekadar tradisi masa lalu, melainkan nafas yang membentuk identitas bangsa di masa depan. Menjaga warisan budaya adalah bentuk kecintaan tertinggi kepada akar kita sendiri."
            </p>

            {{-- Checklist Features --}}
            <ul class="space-y-4">
                @foreach([
                    'Memperkuat Identitas Bangsa', 
                    'Nilai Luhur dalam Kehidupan Modern', 
                    'Warisan untuk Generasi Mendatang'
                ] as $poin)
                <li class="flex items-center text-sm md:text-base text-stone-800 font-semibold tracking-wide">
                    <span class="flex items-center justify-center w-6 h-6 mr-4 text-xs text-white bg-[#521A1A] rounded-full shadow-md shadow-[#521A1A]/20">
                        ✓
                    </span> 
                    {{ $poin }}
                </li>
                @endforeach
            </ul>

            {{-- Link Action --}}
            <div class="pt-4">
                <a href="/tentang" class="inline-flex items-center text-xs font-bold text-[#521A1A] uppercase tracking-widest group">
                    <span class="relative pb-1 after:absolute after:bottom-0 after:left-0 after:w-0 after:h-[2px] after:bg-[#521A1A] group-hover:after:w-full after:transition-all after:duration-300">
                        Pelajari Misi Kami Selengkapnya
                    </span>
                    <span class="ml-2 transform group-hover:translate-x-2 transition-transform duration-300">→</span>
                </a>
            </div>
        </div>
        
    </div>
</section>

{{-- <section id="arsip" class="h-screen flex flex-col justify-center bg-white border-t border-gray-50">
    <div class="max-w-6xl mx-auto px-4 w-full">
        <h2 class="text-3xl font-bold text-gray-800 mb-10 text-center uppercase tracking-widest">Arsip Digital Terbaru</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @isset($data)
                @foreach($data as $row)
                    <div class="bg-stone-50 p-6 rounded-xl border-l-8 border-[#521A1A] shadow-sm">
                        <h4 class="font-bold text-xl text-[#521A1A]">{{ $row->nama }}</h4>
                        <p class="text-gray-600 mt-2">Data ini diambil langsung dari Ontologi Web Semantik.</p>
                        <span class="inline-block mt-4 text-xs font-bold text-gray-400 uppercase">Wilayah: {{ $row->wilayah }}</span>
                    </div>
                @endforeach
            @else
                <div class="col-span-2 text-center py-20 border-2 border-dashed border-gray-200 rounded-2xl">
                    <p class="text-gray-400 italic">Menunggu koneksi Apache Jena Fuseki...</p>
                </div>
            @endisset
        </div>
    </div>
</section> --}}
@endsection