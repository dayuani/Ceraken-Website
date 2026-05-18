@extends('layouts.app')

@section('content')
<section class="relative h-screen flex flex-col items-center justify-center px-6 overflow-hidden bg-stone-50">
    <div class="absolute inset-0 z-0 opacity-[0.03]" 
         style="background-image: radial-gradient(#521A1A 1px, transparent 1px); background-size: 30px 30px;">
    </div>
    
    <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl z-0 pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl z-0 pointer-events-none"></div>
    
    <div class="relative z-10 w-full max-w-4xl text-center">
        <div class="inline-block px-4 py-1.5 mb-6 bg-[#521A1A]/10 text-[#521A1A] rounded-full text-xs font-bold uppercase tracking-[0.3em]">
            Digital Heritage Archive
        </div>

        <h1 class="text-5xl md:text-7xl font-bold text-gray-900 mb-6 tracking-tight leading-tight">
            Arsip Digital <br/>
            <span class="text-[#521A1A]">Kebudayaan Bali</span>
        </h1>
        
        <p class="text-base md:text-lg text-stone-600 mb-12 italic font-light max-w-2xl mx-auto tracking-wide leading-relaxed">
            "Satya Jaya Budaya: Warisan luhur yang terjaga <br class="hidden md:block"/> dalam bingkai digital masa depan."
        </p>

        <form action="{{ url('/search') }}" method="GET" class="relative w-full max-w-xl mx-auto group z-20">
            <input type="text" 
                name="query" 
                placeholder="Cari kebudayaan..." 
                value="{{ request('query') }}"
                class="w-full pl-6 pr-24 py-4 rounded-full border border-stone-200 outline-none focus:border-[#521A1A] transition-all shadow-sm">
            
            <button type="submit" class="absolute right-3 top-1/2 -translate-y-1/2 z-30 bg-[#521A1A] text-white hover:bg-[#3d1313] px-4 py-2 rounded-full transition-colors flex items-center gap-1 text-sm font-medium shadow-md">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                </svg>
                Cari
            </button>
        </form>
    </div>
</section>

<section id="kategori" class="py-24 bg-stone-50 border-t border-gray-100">
    <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-4xl font-bold text-gray-900 mb-4 uppercase tracking-[0.2em]">
                Kategori Kebudayaan
            </h2>
            <div class="w-24 h-1.5 bg-[#521A1A] mx-auto rounded-full"></div>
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
</section>

<section id="pelestarian" class="py-24 bg-white relative overflow-hidden">
    <div class="absolute -top-24 -right-24 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl"></div>

    <div class="max-w-6xl mx-auto px-6 grid md:grid-cols-2 gap-16 items-center">
        
        <div class="relative group">
            <div class="absolute inset-0 bg-[#521A1A] rounded-[2rem] rotate-3 transition-transform group-hover:rotate-6"></div>
            <img src="{{ asset('img/budaya/sanghyangaji.png') }}" 
                 class="relative z-10 w-full aspect-[4/5] object-cover rounded-[2rem] shadow-2xl" 
                 alt="Pelestarian Budaya">
        </div>

        <div class="space-y-8">
            <div class="inline-block px-4 py-1 bg-[#521A1A]/10 text-[#521A1A] font-bold text-xs uppercase tracking-[0.2em] rounded-full">
                Mengapa Harus Melestarikan?
            </div>
            
            <h2 class="text-4xl md:text-5xl font-bold text-gray-900 leading-tight tracking-tight">
                Menjaga Jati Diri <br/>
                <span class="text-[#521A1A]">Warisan Leluhur</span>
            </h2>
            
            <p class="text-lg text-stone-600 leading-relaxed italic">
                "Budaya bukan sekadar tradisi masa lalu, melainkan nafas yang membentuk identitas bangsa di masa depan. Menjaga warisan budaya adalah bentuk kecintaan tertinggi kepada akar kita sendiri."
            </p>

            <ul class="space-y-4">
                @foreach(['Memperkuat Identitas Bangsa', 'Nilai Luhur dalam Kehidupan Modern', 'Warisan untuk Generasi Mendatang'] as $poin)
                <li class="flex items-center text-stone-800 font-medium">
                    <span class="mr-4 text-[#521A1A]">✔</span> {{ $poin }}
                </li>
                @endforeach
            </ul>

            <div class="pt-4">
                <a href="/tentang" class="inline-flex items-center text-[#521A1A] font-bold hover:gap-4 transition-all duration-300">
                    Pelajari lebih lanjut tentang misi kami →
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