@extends('layouts.app')

@section('content')
<section class="py-24 bg-stone-50">
    <div class="max-w-6xl mx-auto px-6">
        <div class="text-center mb-16">
            <h2 class="text-3xl font-bold text-gray-900 uppercase tracking-[0.2em] mb-4">
                Arsip Kebudayaan Bali
            </h2>
            <div class="w-20 h-1 bg-[#521A1A] mx-auto rounded-full"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($categories as $row)
                @php
                    // Logika pembersihan nama URI ontologi
                    $uri = $row->kategori;
                    $rawName = (strpos($uri, '#') !== false) ? substr($uri, strpos($uri, '#') + 1) : basename($uri);
                    $displayName = ucwords(str_replace('_', ' ', $rawName));
                    
                    // PERBAIKAN: Sesuaikan dengan nama properti dari Fuseki (gambarKategori) dan kunci ke folder img/kategori/
                    $gambarKategori = 'img/kategori/default.png'; // Fallback awal
                    
                    if (isset($row->gambarKategori) && !empty($row->gambarKategori)) {
                        // Mengambil hanya nama file (misal: "178221717...png") untuk menghindari duplikasi path folder
                        $namaFileSaja = basename((string)$row->gambarKategori);
                        $gambarKategori = 'img/kategori/' . $namaFileSaja;
                    }
                @endphp
                
                <a href="{{ url('/kebudayaan/'.$rawName) }}" class="group block bg-white p-6 rounded-[30px] border border-gray-200 shadow-sm transition-all duration-500 hover:shadow-2xl hover:border-[#521A1A] hover:-translate-y-2">
                    
                    <div class="w-full aspect-[4/3] rounded-2xl bg-stone-100 mb-6 overflow-hidden relative border border-stone-200/60">
                        {{-- Menampilkan gambar kategori dari public/img/kategori/ --}}
                        <img src="{{ asset($gambarKategori) }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             alt="{{ $displayName }}">
                        
                        <span class="absolute top-4 left-4 bg-white/90 backdrop-blur-sm text-[#521A1A] text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider">
                            {{ $displayName }}
                        </span>
                    </div>

                    <div class="px-2">
                        <h3 class="text-xl font-bold text-gray-900 uppercase tracking-wide mb-4 group-hover:text-[#521A1A] transition-colors">
                            {{ $displayName }}
                        </h3>
                        
                        <div class="flex items-center text-xs font-bold text-[#521A1A] uppercase tracking-widest">
                            Selengkapnya 
                            <span class="ml-2 transform group-hover:translate-x-2 transition-transform">→</span>
                        </div>
                    </div>
                </a>
            @empty
                <div class="col-span-full text-center py-20 bg-white rounded-[40px] border-2 border-dashed border-gray-200">
                    <p class="text-gray-400 italic">Data kategori belum ditemukan.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection