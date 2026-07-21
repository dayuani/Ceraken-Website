@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center bg-white px-4 sm:px-6 md:px-20 pt-28 pb-12 md:py-0">
    <div class="grid md:grid-cols-2 gap-8 md:gap-12 items-center max-w-7xl mx-auto w-full">
        
        {{-- Teks Informasi --}}
        <div>
            <span class="text-[#521A1A] font-bold tracking-[0.3em] uppercase text-xs sm:text-sm">Tentang Kami</span>
            <h1 class="text-3xl sm:text-4xl md:text-5xl font-bold text-gray-900 mt-3 md:mt-4 mb-4 md:mb-6 leading-tight">
                Menjaga Warisan <br class="hidden sm:inline"> Melampaui Zaman.
            </h1>
            <p class="text-gray-600 text-base md:text-lg leading-relaxed">
                Ceraken lahir dari kesadaran akan pentingnya digitalisasi kebudayaan Bali. Dengan memanfaatkan teknologi <strong>Web Semantik (Ontologi)</strong>, kami tidak hanya menyimpan data, tetapi juga membangun keterkaitan antar pengetahuan budaya secara cerdas.
            </p>
        </div>

        {{-- Gambar --}}
        <div class="relative mt-4 md:mt-0">
            <div class="aspect-square bg-stone-100 rounded-2xl overflow-hidden shadow-2xl border-4 md:border-8 border-stone-50">
                <img src="{{ asset('img/hero-img/sec-2.jpg') }}" class="w-full h-full object-cover hover:scale-105 transition duration-700 ease-out" alt="Kebudayaan Bali">
            </div>
        </div>

    </div>
</section>
@endsection