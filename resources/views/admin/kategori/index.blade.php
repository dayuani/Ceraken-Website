@extends('layouts.app')

@section('content')
{{-- pt-32 ditambahkan agar konten turun ke bawah dan tidak tertabrak navbar fixed --}}
<div class="pt-32 pb-24 px-8 bg-stone-50 min-h-screen">
    <div class="max-w-5xl mx-auto">
        
        {{-- Header Section --}}
        <div class="mb-12">
            <h1 class="text-2xl md:text-3xl font-extrabold text-[#521A1A] uppercase tracking-wider">
                Kelola Kategori Kebudayaan
            </h1>
            <p class="text-stone-500 text-xs md:text-sm tracking-wide mt-2">
                Daftar kategori untuk struktur ontologi kebudayaan Anda.
            </p>
        </div>

        {{-- Form Tambah Kategori --}}
        <form action="{{ route('kategori.store') }}" method="POST" class="bg-white p-8 rounded-[24px] shadow-sm border border-stone-200/60 mb-12 flex flex-col sm:flex-row items-center gap-4">
            @csrf
            <div class="flex-1 w-full">
                <input type="text" name="nama" placeholder="Masukkan Nama Kategori Baru..." 
                       class="w-full border border-stone-200 p-4 rounded-xl text-sm focus:ring-2 focus:ring-[#521A1A] outline-none transition-all" required>
            </div>
            <button type="submit" class="w-full sm:w-auto bg-[#521A1A] text-white px-8 py-4 rounded-xl text-xs font-bold uppercase tracking-widest hover:bg-stone-900 transition-all shadow-md shadow-[#521A1A]/10">
                + Tambah Kategori
            </button>
        </form>

        {{-- Tabel Data --}}
        <div class="bg-white rounded-[24px] shadow-sm border border-stone-200/60 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full min-w-max">
                    <thead>
                        <tr class="bg-stone-100/80 text-stone-600 uppercase text-xs tracking-widest font-bold border-b border-stone-200">
                            <th class="p-6 text-left">Nama Kategori</th>
                            <th class="p-6 text-center">Kelola Individu</th>
                            <th class="p-6 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @foreach($categories as $row)
                            @php
                                $uri = (string)$row->kategori;
                                $slug = (strpos($uri, '#') !== false) ? substr($uri, strpos($uri, '#') + 1) : basename($uri);
                                $name = ucwords(str_replace('_', ' ', $slug));
                            @endphp
                            <tr class="hover:bg-stone-50/80 transition-colors">
                                <td class="p-6 text-sm font-bold text-stone-800 tracking-wide">
                                    {{ $name }}
                                </td>
                                <td class="p-6 text-center">
                                    <a href="{{ route('admin.individu.index', $slug) }}" 
                                       class="text-[#521A1A] font-bold hover:text-stone-900 text-xs uppercase tracking-wider inline-flex items-center gap-2 group">
                                        <span>Kelola Isi</span> 
                                        <span class="transform group-hover:translate-x-1 transition-transform">→</span>
                                    </a>
                                </td>
                                <td class="p-6 text-center">
                                    <div class="flex items-center justify-center gap-4">
                                        <button onclick="openEditModal('{{ base64_encode($uri) }}', '{{ $name }}')" 
                                                class="px-4 py-2 bg-blue-50 text-blue-600 font-semibold rounded-lg text-xs hover:bg-blue-100/80 transition-all">
                                            Edit
                                        </button>
                                    
                                        <form action="{{ route('kategori.destroy', base64_encode($uri)) }}" method="POST" class="inline">
                                            @csrf @method('DELETE')
                                            <button class="px-4 py-2 bg-red-50 text-red-600 font-semibold rounded-lg text-xs hover:bg-red-100/80 transition-all" 
                                                    onclick="return confirm('Hapus kategori ini?')">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        
    </div>
</div>

{{-- Modal Box Edit --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/60 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white p-8 rounded-[24px] w-full max-w-md shadow-2xl border border-stone-100 animate-fade-in">
        <h2 class="text-xl font-bold mb-6 text-stone-900 uppercase tracking-wide border-b border-stone-100 pb-4">
            Edit Kategori
        </h2>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="mb-6">
                <input type="text" id="editNama" name="nama" class="w-full border border-stone-200 p-4 rounded-xl text-sm outline-none focus:ring-2 focus:ring-[#521A1A] transition-all" required>
            </div>
            <div class="flex justify-end gap-4">
                <button type="button" onclick="closeEditModal()" 
                        class="px-6 py-3 bg-stone-100 text-stone-700 rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-stone-200 transition-all">
                    Batal
                </button>
                <button type="submit" 
                        class="px-6 py-3 bg-[#521A1A] text-white rounded-xl text-xs font-bold uppercase tracking-wider hover:bg-stone-900 transition-all shadow-md shadow-[#521A1A]/10">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(encodedUri, currentName) {
        const modal = document.getElementById('editModal');
        const form = document.getElementById('editForm');
        const input = document.getElementById('editNama');
        
        form.action = `/admin/kategori/${encodedUri}`;
        input.value = currentName;
        
        modal.classList.remove('hidden');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.add('hidden');
    }
</script>
@endsection