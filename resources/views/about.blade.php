@extends('layouts.app')

@section('content')
<section class="h-screen flex items-center bg-white px-6 md:px-20">
    <div class="grid md:grid-cols-2 gap-12 items-center max-w-7xl mx-auto">
        <div>
            <span class="text-[#521A1A] font-bold tracking-[0.3em] uppercase text-sm">Tentang Kami</span>
            <h1 class="text-5xl font-bold text-gray-900 mt-4 mb-6 leading-tight">
                Menjaga Warisan <br> Melampaui Zaman.
            </h1>
            <p class="text-gray-600 text-lg leading-relaxed">
                Ceraken lahir dari kesadaran akan pentingnya digitalisasi kebudayaan Bali. Dengan memanfaatkan teknologi **Web Semantik (Ontologi)**, kami tidak hanya menyimpan data, tetapi juga membangun keterkaitan antar pengetahuan budaya secara cerdas.
            </p>
        </div>
        <div class="relative">
            <div class="aspect-square bg-stone-100 rounded-2xl overflow-hidden shadow-2xl border-8 border-stone-50">
                <div class="w-full h-full flex items-center justify-center text-gray-300 italic">
                  <img src="{{ asset('img/hero-img/sec-2.jpg') }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-700 ease-out" alt="Kebudayaan Bali">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="h-screen flex items-center bg-[#521A1A] text-white px-6 md:px-20">
    <div class="max-w-4xl mx-auto text-center">
        <h2 class="text-3xl font-bold mb-12">Misi Kami</h2>
        <div class="grid md:grid-cols-2 gap-10">
            <div class="p-8 border border-white/20 rounded-2xl hover:bg-white/10 transition">
                <h3 class="text-xl font-bold mb-4">Preservasi Digital</h3>
                <p class="text-white/70">Mengarsipkan setiap detail seni, tradisi, dan wilayah di Bali ke dalam struktur data yang terorganisir.</p>
            </div>
            <div class="p-8 border border-white/20 rounded-2xl hover:bg-white/10 transition">
                <h3 class="text-xl font-bold mb-4">Aksesibilitas Tinggi</h3>
                <p class="text-white/70">Memudahkan peneliti dan masyarakat umum untuk mencari informasi budaya dengan akurasi yang tinggi.</p>
            </div>
        </div>
    </div>
</section>
@endsection