@extends('layouts.app')

@section('content')
<section class="py-20 bg-stone-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        
        <div class="flex justify-between items-center mb-8">
            {{-- Tombol Kembali --}}
            <a href="javascript:history.back()" class="text-[#521A1A] font-bold inline-block hover:-translate-x-1 transition-transform">
                ← Kembali
            </a>
            
            {{-- Tombol Edit: Hanya muncul jika pengguna sudah login (Admin) --}}
            
               
           
        </div>

        {{-- Notifikasi Sukses setelah Update Data --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        {{-- Judul Individu --}}
        <h1 class="text-4xl font-bold text-gray-900 mb-6 uppercase tracking-wider">{{ $nama }}</h1>

        {{-- BAGIAN FOTO GALERI (Menggantikan penampung foto tunggal lama) --}}
        <div class="mb-8">
            @if($detail && $detail->galleries->count() > 0)
                {{-- Jika ada foto di galeri, tampilkan dalam bentuk grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach($detail->galleries as $gallery)
                        <div class="w-full h-80 bg-gray-200 rounded-3xl overflow-hidden shadow-sm border border-gray-100">
                            <img src="{{ asset('storage/' . $gallery->foto_path) }}" alt="{{ $nama }}" class="w-full h-full object-cover hover:scale-105 transition-all duration-300">
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Tampilan jika foto belum diunggah --}}
                <div class="w-full h-80 bg-gray-200 rounded-3xl overflow-hidden flex items-center justify-center text-gray-400 italic">
                    Foto tidak tersedia
                </div>
            @endif
        </div>

        {{-- BAGIAN DESKRIPSI --}}
        <div class="prose max-w-none text-gray-700 leading-relaxed text-lg">
            <p>
                {{-- Menampilkan deskripsi dari database lokal jika ada, jika tidak ada tampilkan teks default --}}
                {!! !empty($detail->deskripsi) ? nl2br(e($detail->deskripsi)) : 'Deskripsi mengenai ' . $nama . ' belum tersedia.' !!}
            </p>
        </div>

    </div>
</section>
@endsection