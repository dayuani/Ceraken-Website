@extends('layouts.app')

@section('content')
<section class="py-20 bg-stone-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        
        {{-- Tombol Batal / Kembali --}}
        <div class="mb-8">
            <a href="{{ route('budaya.detail', $id) }}" class="text-[#521A1A] font-bold inline-flex items-center hover:-translate-x-1 transition-transform">
                <span class="mr-2">←</span> Batal & Kembali
            </a>
        </div>

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-2xl mb-6 shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white p-8 md:p-10 rounded-3xl shadow-sm border border-gray-100">
            <h2 class="text-3xl font-bold text-gray-900 mb-2">Edit Detail</h2>
            <p class="text-gray-500 mb-8 uppercase tracking-wider font-semibold text-sm">
                Individu: <span class="text-[#521A1A]">{{ $nama }}</span>
            </p>

            {{-- Form Update Deskripsi & Upload Foto --}}
            <form action="{{ route('budaya.detail.update', $id) }}" method="POST" enctype="multipart/form-data" class="space-y-8">
                @csrf
                @method('PUT')

                {{-- Input Teks Deskripsi --}}
                <div class="space-y-2">
                    <label for="deskripsi" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                        Deskripsi Kebudayaan
                    </label>
                    <textarea 
                        name="deskripsi" 
                        id="deskripsi" 
                        rows="10" 
                        class="w-full px-5 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#521A1A]/20 focus:border-[#521A1A] text-gray-800 outline-none transition-all resize-y text-base leading-relaxed" 
                        placeholder="Tuliskan deskripsi lengkap mengenai {{ $nama }} di sini..."
                    >{{ old('deskripsi', $detail->deskripsi ?? '') }}</textarea>
                    @error('deskripsi')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Input File Multi-Upload Foto --}}
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
                        Tambah Foto ke Galeri
                    </label>
                    <div class="border-2 border-dashed border-gray-200 rounded-2xl p-6 hover:border-[#521A1A]/40 transition-colors bg-stone-50/50">
                        <input 
                            type="file" 
                            name="fotos[]" 
                            id="fotos"
                            multiple 
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#521A1A] file:text-white hover:file:bg-[#3d1313] file:cursor-pointer file:transition-all"
                        >
                        <p class="text-xs text-gray-400 mt-3">
                            * Anda dapat memilih lebih dari 1 foto sekaligus. Format yang didukung: JPG, JPEG, PNG, WEBP (Maks. 2MB per file).
                        </p>
                    </div>
                    @error('fotos.*')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tombol Aksi Form --}}
                <div class="pt-6 border-t border-gray-100 flex justify-end gap-3">
                    <a href="{{ route('budaya.detail', $id) }}" class="px-6 py-3 border border-gray-200 rounded-full text-sm font-bold text-gray-700 hover:bg-stone-50 transition-colors">
                        Batal
                    </a>
                    <button type="submit" class="px-8 py-3 bg-[#521A1A] hover:bg-[#3d1313] text-white rounded-full text-sm font-bold transition-all shadow-sm">
                        Simpan Perubahan
                    </button>
                </div>
            </form>

            {{-- Bagian Menghapus Foto Galeri yang Sudah Ada (Delete Form) --}}
            @if($detail && $detail->galleries->count() > 0)
                <div class="mt-12 pt-8 border-t border-gray-200">
                    <h3 class="text-lg font-bold text-gray-900 mb-2 uppercase tracking-wider">Kelola Galeri Foto</h3>
                    <p class="text-xs text-gray-400 mb-6">Arahkan kursor ke foto lalu klik "Hapus" jika ingin membuangnya dari galeri.</p>
                    
                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                        @foreach($detail->galleries as $gallery)
                            <div class="relative group rounded-2xl overflow-hidden border border-gray-100 h-32 shadow-sm">
                                <img src="{{ asset('storage/' . $gallery->foto_path) }}" alt="Galeri {{ $nama }}" class="w-full h-full object-cover">
                                
                                {{-- Tombol Delete Overlay --}}
                                <form action="{{ route('budaya.gallery.destroy', $gallery->id) }}" method="POST" class="absolute inset-0 bg-black/50 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-200">
                                    @csrf
                                    @method('DELETE')
                                    <button 
                                        type="submit" 
                                        onclick="return confirm('Apakah Anda yakin ingin menghapus foto ini?')" 
                                        class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-full text-xs font-bold transition-colors shadow-md"
                                    >
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>
</section>
@endsection