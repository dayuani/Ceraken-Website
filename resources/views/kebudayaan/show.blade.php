@extends('layouts.app')

@section('content')
<section class="py-20 bg-stone-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        <a href="/kebudayaan" class="group text-[#521A1A] font-semibold mb-8 inline-flex items-center transition-all hover:-translate-x-1">
            <span class="mr-2">←</span> Kembali ke Kategori
        </a>
        
        <div class="mb-10">
            <h2 class="text-3xl font-bold text-gray-900 uppercase tracking-[0.1em]">
                Daftar: <span class="text-[#521A1A]">{{ $categoryName }}</span>
            </h2>
            <div class="w-16 h-1 bg-[#521A1A] mt-4 rounded-full"></div>
        </div>

        <div class="space-y-4">
            @forelse($individuals as $ind)
                @php
                    $rawString = $ind->individu;
                    
                    // Deteksi separator: gunakan '#' jika ada, jika tidak gunakan '/' terakhir
                    if (str_contains($rawString, '#')) {
                        $displayName = explode('#', $rawString)[1] ?? $rawString;
                        $idValue = explode('#', $rawString)[1] ?? '';
                    } else {
                        $parts = explode('/', $rawString);
                        $displayName = end($parts);
                        $idValue = $displayName;
                    }
                @endphp

                <div class="group bg-white p-6 rounded-2xl border border-gray-100 shadow-sm hover:shadow-xl hover:border-[#521A1A]/30 transition-all duration-300 flex justify-between items-center">
                    <div>
                        <h3 class="font-semibold text-lg text-gray-800 group-hover:text-[#521A1A] transition-colors">
                            {{ str_replace('_', ' ', $displayName) }}
                        </h3>
                        {{-- <p class="text-xs text-gray-400 font-mono mt-1 break-all">
                            {{ $rawString }}
                        </p> --}}
                    </div>

                    @if(!empty($idValue))
                        <a href="{{ route('budaya.detail', ['id' => $idValue]) }}" 
                           class="px-6 py-2 bg-stone-100 text-stone-800 rounded-full text-sm font-semibold hover:bg-[#521A1A] hover:text-white transition-all duration-300">
                           Detail
                        </a>
                    @else
                        <span class="px-6 py-2 bg-gray-100 text-gray-400 rounded-full text-sm font-semibold cursor-not-allowed">
                            No ID
                        </span>
                    @endif
                </div>
            @empty
                <div class="text-center py-16 bg-white rounded-3xl border border-dashed border-gray-200">
                    <p class="text-gray-400">Belum ada data tersedia untuk kategori ini.</p>
                </div>
            @endforelse
        </div>
    </div>
</section>
@endsection