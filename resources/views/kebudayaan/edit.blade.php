@extends('layouts.app')

@section('content')
<section class="py-20 bg-stone-50 min-h-screen">
    <div class="max-w-4xl mx-auto px-6">
        
        {{-- Tombol Batal / Kembali --}}
        {{-- <div class="mb-8">
            <a href="{{ route('budaya.detail', $id) }}" class="text-[#521A1A] font-bold inline-flex items-center hover:-translate-x-1 transition-transform">
                <span class="mr-2">←</span> Batal & Kembali
            </a>
        </div> --}}
        <div class="mb-8">
    <a href="{{ url('/admin/dashboard') }}" class="text-[#521A1A] font-bold inline-flex items-center hover:-translate-x-1 transition-transform">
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
                <div class="space-y-3">
    <!-- Label Input -->
    <label for="deskripsi" class="block text-sm font-bold text-gray-700 uppercase tracking-wider">
        Deskripsi Kebudayaan
    </label>
    
    <!-- Textarea penampung utama yang akan digantikan secara otomatis oleh CKEditor 5 -->
    <div class="editor-wrapper relative">
        <textarea 
            name="deskripsi" 
            id="deskripsi" 
            rows="10" 
            class="hidden w-full px-5 py-4 border border-gray-200 rounded-2xl focus:ring-2 focus:ring-[#521A1A]/20 focus:border-[#521A1A] text-gray-800 outline-none transition-all resize-y text-base leading-relaxed" 
            placeholder="Tuliskan deskripsi lengkap mengenai {{ $nama ?? 'kebudayaan' }} di sini..."
        >{{ old('deskripsi', $detail->deskripsi ?? '') }}</textarea>
    </div>

    
    
    <!-- Validasi Error dari Laravel -->
    @error('deskripsi')
        <p class="text-red-500 text-xs mt-1 font-semibold flex items-center">
            <span class="mr-1">⚠️</span> {{ $message }}
        </p>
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
                {{-- <div class="space-y-3">
                        <label for="jenis_kebudayaan" class="block text-sm font-bold text-stone-700 uppercase tracking-wider">
                            Jenis Kebudayaan <span class="text-stone-400 font-normal">(Opsional)</span>
                        </label>
                        <div class="relative max-w-xl">
                            <select 
                                name="jenis_kebudayaan" 
                                id="jenisKebudayaanInput" 
                                class="w-full px-5 py-4 bg-stone-50 border border-stone-200 rounded-2xl focus:ring-2 focus:ring-brand/20 focus:border-brand text-stone-800 outline-none transition-all text-base cursor-pointer appearance-none shadow-sm hover:border-stone-300"
                            >
                                <option value="">-- Pilih Jenis Kebudayaan --</option>
                                <option value="Berwujud" selected>Berwujud (Tangible)</option>
                                <option value="Tidak Berwujud">Tidak Berwujud (Intangible)</option>
                            </select>
                            <!-- Custom Arrow Icon -->
                            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-5 text-stone-500">
                                <svg class="fill-current h-5 w-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path d="M9.293 12.95l.707.707L15.657 8l-1.414-1.414L10 10.828 5.757 6.586 4.343 8z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="text-xs text-stone-400">Klasifikasikan budaya apakah bersifat fisik (berwujud) atau non-fisik (tidak berwujud).</p>
                    </div> --}}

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

<!-- Import CKEditor 5 Classic Build -->
<script src="https://cdn.ckeditor.com/ckeditor5/39.0.1/classic/ckeditor.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        ClassicEditor
            .create(document.querySelector('#deskripsi'), {
                // Konfigurasi Toolbar lengkap ala Word / Google Docs
                toolbar: {
                    items: [
                        'heading', '|', 
                        'bold', 'italic', '|',
                        'bulletedList', 'numberedList', 'blockQuote', '|',
                        'undo', 'redo'
                    ],
                    shouldNotGroupWhenFull: true
                },
                // Batasi opsi heading agar sesuai dengan kebutuhan H1, H2, dan Paragraf Normal
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Teks Normal (Paragraf)', class: 'ck-heading_paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1 (H1)', class: 'ck-heading_heading1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2 (H2)', class: 'ck-heading_heading2' }
                    ]
                },
                placeholder: 'Tuliskan deskripsi lengkap di sini. Blok teks untuk membuat Bold, Italic, atau mengubahnya ke H1/H2...'
            })
            .then(editor => {
                // Menyesuaikan tinggi editor default setelah berhasil dimuat
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '320px', editor.editing.view.document.getRoot());
                });
            })
            .catch(error => {
                console.error('Ada kendala saat memuat CKEditor:', error);
            });
    });
</script>

<style>
    /* Menghilangkan border default CKEditor agar menyatu dengan estetika website */
    .ck-editor {
        font-family: inherit !important;
        --ck-color-base-border: #e5e7eb !important;
        --ck-color-focus-border: #521A1A !important;
        --ck-color-shadow: rgba(82, 26, 26, 0.1) !important;
    }

    /* Melengkungkan bagian toolbar atas editor */
    .ck.ck-editor__top .ck-toolbar {
        border-top-left-radius: 1rem !important;
        border-top-right-radius: 1rem !important;
        border-bottom: 1px solid #e5e7eb !important;
        background-color: #f9fafb !important;
        padding: 0.5rem 0.75rem !important;
    }

    /* Melengkungkan dan merapikan bagian kolom input editor di bawah toolbar */
    .ck-editor__editable_inline {
        border-bottom-left-radius: 1rem !important;
        border-bottom-right-radius: 1rem !important;
        padding-left: 1.5rem !important;
        padding-right: 1.5rem !important;
        padding-top: 1.25rem !important;
        padding-bottom: 1.25rem !important;
        font-size: 1rem !important;
        line-height: 1.75 !important;
        color: #1f2937 !important;
        outline: none !important;
    }

    /* Efek visual transisi warna border saat editor aktif fokus (Warna khas #521A1A) */
    .ck.ck-editor__editable_inline:focus {
        border-color: #521A1A !important;
        box-shadow: 0 0 0 4px rgba(82, 26, 26, 0.15) !important;
        transition: all 0.2s ease-in-out;
    }

    /* Styling elemen visual HTML hasil render editor agar terbaca dengan baik oleh pengguna */
    .ck-content h1 {
        font-size: 1.875rem !important; /* 30px */
        font-weight: 800 !important;
        margin-top: 1.5rem !important;
        margin-bottom: 1rem !important;
        color: #111827 !important;
    }

    .ck-content h2 {
        font-size: 1.5rem !important; /* 24px */
        font-weight: 700 !important;
        margin-top: 1.25rem !important;
        margin-bottom: 0.75rem !important;
        color: #1f2937 !important;
    }

    .ck-content ul {
        list-style-type: disc !important;
        padding-left: 1.50rem !important;
        margin-bottom: 1rem !important;
    }

    .ck-content ol {
        list-style-type: decimal !important;
        padding-left: 1.50rem !important;
        margin-bottom: 1rem !important;
    }
</style>