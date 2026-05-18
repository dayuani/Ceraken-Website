@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-stone-50 pt-36 pb-16">
    <div class="max-w-6xl mx-auto px-6">
        
        <div class="text-center mb-12">
            <span class="text-xs font-bold uppercase tracking-[0.3em] text-[#521A1A] bg-[#521A1A]/10 px-4 py-1.5 rounded-full">
                Boyer-Moore String Matching
            </span>
            <h1 class="text-4xl font-bold text-gray-900 mt-4 tracking-tight">Hasil Pencarian Budaya</h1>
            <p class="text-stone-500 mt-2">Menelusuri warisan luhur Bali berdasarkan kecocokan teks algoritma</p>
        </div>

        @if(!empty($query))
            <div class="mb-8 p-4 bg-white rounded-2xl border border-stone-100 shadow-sm flex justify-between items-center">
                <p class="text-stone-600 font-medium">
                    Menampilkan hasil untuk kata kunci: <span class="text-[#521A1A] font-bold">"{{ $query }}"</span>
                </p>
                <span class="bg-[#521A1A] text-white text-xs font-bold px-3 py-1.5 rounded-full">
                    {{ count($results) }} Individu Ditemukan
                </span>
            </div>
        @endif

        @if(count($results) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach($results as $item)
                    <div class="group block bg-white p-5 rounded-[30px] border border-stone-200/60 shadow-sm transition-all duration-500 hover:shadow-xl hover:border-[#521A1A] hover:-translate-y-1">
                        
                        <div class="w-full aspect-[4/3] rounded-2xl bg-stone-100 mb-6 overflow-hidden relative">
                            <img src="{{ asset($item->gambar) }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                                 alt="{{ $item->nama }}">
                            
                            <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-[#521A1A] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                                {{ $item->kategori }}
                            </span>
                        </div>

                        <div class="px-2">
                            <h3 class="text-xl font-bold text-gray-900 mb-2 group-hover:text-[#521A1A] transition-colors leading-snug">
                                {{ $item->nama }}
                            </h3>
                            <p class="text-stone-500 text-sm line-clamp-3 leading-relaxed mb-4">
                                {{ $item->deskripsi }}
                            </p>
                            
                            @php
                                $cleanUriName = (strpos($item->uri, '#') !== false) ? substr($item->uri, strpos($item->uri, '#') + 1) : basename($item->uri);
                            @endphp
                            <a href="{{ url('/kebudayaan/detail/'.$cleanUriName) }}" 
                               class="inline-flex items-center text-xs font-bold text-[#521A1A] uppercase tracking-widest hover:underline">
                                Selengkapnya 
                                <span class="ml-2 transform group-hover:translate-x-2 transition-transform">→</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center py-20 bg-white rounded-[40px] border border-stone-200/60 shadow-sm">
                <div class="text-6xl mb-6">🍂</div>
                <h3 class="text-xl font-bold text-gray-800">Kebudayaan Tidak Ditemukan</h3>
                <p class="text-stone-500 mt-2 max-w-md mx-auto">Kami tidak dapat menemukan kecocokan untuk kata kunci "{{ $query }}". Coba cari kata kunci kategori seperti "Ritus" atau nama spesifik seperti "Sanghyang".</p>
                <a href="{{ url('/') }}" class="mt-8 inline-block px-6 py-3 bg-[#521A1A] text-white font-bold rounded-xl hover:bg-black transition-colors shadow-lg">
                    Kembali ke Beranda
                </a>
            </div>
        @endif

    </div>
</div>
@endsection