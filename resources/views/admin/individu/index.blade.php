@extends('layouts.app')

@section('content')
<div class="p-8 bg-stone-50 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('admin.dashboard') }}" class="text-stone-500 hover:text-[#521A1A] transition-colors mb-6 inline-block font-medium">
            ← Kembali ke Kategori
        </a>
        
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#521A1A] mb-2 tracking-tight">Kelola Individu</h1>
            <p class="text-stone-500 font-medium uppercase text-xs tracking-widest">{{ ucwords(str_replace('_', ' ', $category)) }}</p>
        </div>

        {{-- Form Tambah Individu --}}
        <form action="{{ route('individu.store', $category) }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-stone-200/80 mb-8 flex gap-4 items-center w-full">
    @csrf
    
    <div class="flex-1">
        <label for="nama_input" class="block text-xs font-bold uppercase tracking-wider text-stone-500 mb-2">
            Nama Individu Baru (Kategori: {{ $category }})
        </label>
        <input 
            type="text" 
            id="nama_input"
            name="nama" 
            placeholder="Contoh: Tari Kecak, Lawar Ayam, Ambu Putih..." 
            class="w-full border border-stone-200 p-3 rounded-xl focus:ring-2 focus:ring-[#521A1A] focus:border-[#521A1A] outline-none font-medium text-stone-800 placeholder-stone-400 transition-all" 
            required
        >
    </div>
    
    <div class="pt-6">
        <button type="submit" class="bg-[#521A1A] text-white px-6 py-3.5 rounded-xl font-bold hover:bg-black transition-all shadow-md hover:shadow-lg whitespace-nowrap">
            + Tambah Individu
        </button>
    </div>
</form>

        {{-- Tabel Data Individu --}}
        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-stone-50 text-stone-600 uppercase text-xs tracking-widest font-bold">
                        <th class="p-5 text-left">Nama Individu</th>
                        <th class="p-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($individuals as $row)
                        @php
                            $uri = (string)$row->individu;

                            // 1. Ambil nama murni dengan membuang path URL/Namespace awal
                            $rawName = basename($uri);

                            // 2. Jika masih mengandung tanda pagar (#), bersihkan bagian kirinya (untitled-ontology-14#)
                            if (str_contains($rawName, '#')) {
                                $name = explode('#', $rawName)[1] ?? $rawName;
                            } else {
                                $name = $rawName;
                            }

                            // 3. Ambil ID murni secara aman untuk parameter rute edit detail
                            if (str_contains($uri, '#')) {
                                $idValue = explode('#', $uri)[1] ?? $uri;
                            } else {
                                $idValue = basename($uri);
                            }
                        @endphp
                        <tr class="hover:bg-stone-50 transition-colors group">
                            <td class="p-5 font-semibold text-stone-800">
                                {{-- Menampilkan nama bersih tanpa underscore dan tanpa path ontologi lama --}}
                                {{ str_replace('_', ' ', $name) }}
                            </td>
                            <td class="p-5 flex justify-center items-center gap-3">
                                
                                {{-- BUTTON: Edit Deskripsi & Galeri --}}
                                @auth
                                    @if(!empty($idValue))
                                        <a href="{{ route('budaya.detail.edit', $idValue) }}" 
                                        class="px-4 py-1.5 bg-amber-600 hover:bg-amber-700 text-white rounded-xl text-xs font-semibold transition-all shadow-sm flex items-center gap-1">
                                        ✏️ Edit Deskripsi & Galeri
                                        </a>
                                    @endif
                                @endauth

                                {{-- Button Edit Nama Ontologi --}}
                                <button onclick="openEditModal('{{ base64_encode($uri) }}', '{{ $name }}')" 
                                        class="px-3 py-1.5 bg-blue-50 text-blue-600 rounded-xl text-xs font-semibold hover:bg-blue-100 transition">
                                    Edit Nama
                                </button>
                                
                                {{-- Button Hapus --}}
                                <form action="{{ route('individu.destroy', base64_encode($uri)) }}" method="POST" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="px-3 py-1.5 bg-red-50 text-red-600 rounded-xl text-xs font-semibold hover:bg-red-100 transition" 
                                            onclick="return confirm('Hapus individu ini?')">
                                        Hapus
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
            </div>
        </div>

{{-- Modal Box Edit Nama --}}
<div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white p-8 rounded-3xl w-96 shadow-2xl border border-stone-100">
        <h2 class="text-2xl font-bold mb-6 text-stone-800">Edit Individu</h2>
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <input type="text" id="editNama" name="nama" class="w-full border border-stone-200 p-4 rounded-xl mb-6 outline-none focus:ring-2 focus:ring-[#521A1A]" required>
            <div class="flex justify-end gap-3">
                <button type="button" onclick="closeEditModal()" class="px-6 py-3 bg-stone-100 text-stone-700 rounded-xl font-semibold hover:bg-stone-200 transition">Batal</button>
                <button type="submit" class="px-6 py-3 bg-[#521A1A] text-white rounded-xl font-semibold hover:bg-black transition">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openEditModal(encodedUri, currentName) {
        const form = document.getElementById('editForm');
        form.action = `/admin/kategori/{{ $category }}/individu/${encodeURIComponent(encodedUri)}`;
        document.getElementById('editNama').value = currentName;
        document.getElementById('editModal').classList.remove('hidden');
    }
    function closeEditModal() { 
        document.getElementById('editModal').classList.add('hidden'); 
    }
</script>
@endsection