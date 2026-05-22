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
            <div class="w-full mt-6">
                <div class="overflow-hidden bg-white border border-stone-200 rounded-2xl shadow-sm w-full">
                    <table class="w-full text-left border-collapse table-fixed">
                        <thead>
                            <tr class="bg-stone-50 border-b border-stone-200">
                                <th class="w-[80%] p-5 text-sm font-bold uppercase tracking-wider text-stone-600 pl-8">
                                    Nama Kebudayaan
                                </th>
                                <th class="w-[20%] p-5 text-sm font-bold uppercase tracking-wider text-stone-600 text-right pr-8">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            @foreach($results as $item)
                                <tr class="hover:bg-stone-50/80 transition-colors duration-200">
                                    <td class="p-5 text-base font-semibold text-stone-900 pl-8 truncate">
                                        {{ $item->nama }}
                                    </td>
                                    
                                    <td class="p-5 text-right pr-8">
                                        @php
                                            // Ekstraksi nama fragment URI secara dinamis untuk parameter rute detail
                                            $cleanUriName = (strpos($item->uri, '#') !== false) 
                                                ? substr($item->uri, strpos($item->uri, '#') + 1) 
                                                : basename($item->uri);
                                        @endphp
                                        <a href="{{ url('/kebudayaan/detail/'.$cleanUriName) }}" 
                                           class="inline-flex items-center text-sm font-bold text-[#521A1A] hover:text-[#7d2c2c] tracking-wide transition-colors group">
                                            <span>Selengkapnya</span>
                                            <span class="transform group-hover:translate-x-1 transition-transform duration-200 ml-1.5">→</span>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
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