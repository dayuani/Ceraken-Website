@extends('layouts.app')

@section('content')
<section class="min-h-screen flex items-center bg-stone-50 px-4 sm:px-6 md:px-20 py-24 md:py-0">
    <div class="max-w-6xl mx-auto w-full grid md:grid-cols-2 gap-8 md:gap-16 bg-white p-6 sm:p-10 md:p-16 rounded-2xl md:rounded-3xl shadow-xl border border-gray-100">
        
        {{-- Informasi Kontak --}}
        <div>
            <h2 class="text-2xl sm:text-3xl md:text-4xl font-bold text-gray-900 mb-4 md:mb-6">Hubungi Kami</h2>
            <p class="text-sm md:text-base text-gray-600 mb-6 md:mb-10">Punya pertanyaan mengenai data ontologi atau ingin berkontribusi? Silakan kirimkan pesan kepada tim Ceraken.</p>
            
            <div class="space-y-4 md:space-y-6">
                <div class="flex items-center space-x-4">
                    <div class="bg-red-50 p-3 rounded-full text-[#521A1A] shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <span class="text-sm md:text-base text-gray-700">Denpasar, Bali, Indonesia</span>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-red-50 p-3 rounded-full text-[#521A1A] shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <span class="text-sm md:text-base text-gray-700 break-all">info@cerakenbali.com</span>
                </div>
            </div>
        </div>

        {{-- Form Kontak --}}
        <form action="#" class="space-y-4">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Lengkap</label>
                <input type="text" class="w-full px-4 py-2.5 md:py-3 text-sm md:text-base rounded-xl border border-gray-200 focus:border-[#521A1A] focus:ring-1 focus:ring-[#521A1A] outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Email</label>
                <input type="email" class="w-full px-4 py-2.5 md:py-3 text-sm md:text-base rounded-xl border border-gray-200 focus:border-[#521A1A] focus:ring-1 focus:ring-[#521A1A] outline-none transition">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Pesan</label>
                <textarea rows="4" class="w-full px-4 py-2.5 md:py-3 text-sm md:text-base rounded-xl border border-gray-200 focus:border-[#521A1A] focus:ring-1 focus:ring-[#521A1A] outline-none transition"></textarea>
            </div>
            <button type="submit" class="w-full bg-[#521A1A] text-white py-3.5 md:py-4 rounded-xl font-bold hover:bg-red-900 transition-all shadow-lg active:scale-95 text-sm md:text-base">
                Kirim Pesan
            </button>
        </form>

    </div>
</section>
@endsection