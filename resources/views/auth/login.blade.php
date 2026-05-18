@extends('layouts.app')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-stone-50 px-4 pt-36 pb-12 relative">
    
    <div class="absolute inset-0 overflow-hidden z-0 pointer-events-none">
        <div class="absolute -top-24 -left-24 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl"></div>
        <div class="absolute bottom-0 right-0 w-96 h-96 bg-[#521A1A]/5 rounded-full blur-3xl"></div>
    </div>

    <div class="w-full max-w-md relative z-10">
        <div class="text-center mb-10">
            <h2 class="text-4xl font-bold text-gray-900 tracking-tight">Admin Login</h2>
            <p class="text-stone-500 mt-2 font-medium">Selamat datang kembali di Ceraken</p>
        </div>

        <div class="bg-white p-10 rounded-3xl shadow-2xl shadow-stone-200/50 border border-stone-100">
            <form action="/login" method="POST" class="space-y-6">
                @csrf
                
                <div>
                    <label class="block text-xs font-bold text-stone-500 uppercase tracking-widest mb-2">Email Address</label>
                    <input type="email" name="email" required 
                           class="w-full px-5 py-4 rounded-xl border border-stone-200 focus:border-[#521A1A] focus:ring-2 focus:ring-[#521A1A]/20 outline-none transition-all"
                           placeholder="admin@ceraken.id">
                </div>

                <div>
                    <div class="flex justify-between mb-2">
                        <label class="block text-xs font-bold text-stone-500 uppercase tracking-widest">Password</label>
                    </div>
                    <input type="password" name="password" required 
                           class="w-full px-5 py-4 rounded-xl border border-stone-200 focus:border-[#521A1A] focus:ring-2 focus:ring-[#521A1A]/20 outline-none transition-all"
                           placeholder="••••••••">
                </div>

                @if ($errors->any())
                    <div class="p-4 bg-red-50 border border-red-100 rounded-xl">
                        <p class="text-red-600 text-sm font-medium">{{ $errors->first() }}</p>
                    </div>
                @endif

                <button type="submit" 
                        class="w-full bg-[#521A1A] text-white py-4 rounded-xl font-bold hover:bg-black transition-all transform hover:-translate-y-0.5 active:scale-95 shadow-lg shadow-[#521A1A]/30">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
        
        <div class="mt-8 text-center text-xs text-stone-400 font-medium uppercase tracking-widest">
            &copy; {{ date('Y') }} Ceraken Bali
        </div>
    </div>
</div>
@endsection