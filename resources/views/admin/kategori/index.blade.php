@extends('layouts.app')

@section('content')
<div class="p-8 bg-stone-50 min-h-screen">
    <div class="max-w-5xl mx-auto">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-[#521A1A] tracking-tight">Kelola Kategori Kebudayaan</h1>
            <p class="text-stone-500 mt-1">Daftar kategori untuk ontologi kebudayaan Anda.</p>
        </div>

        <form action="{{ route('kategori.store') }}" method="POST" class="bg-white p-6 rounded-2xl shadow-sm border border-stone-100 mb-8 flex items-center gap-4">
            @csrf
            <div class="flex-1">
                <input type="text" name="nama" placeholder="Masukkan Nama Kategori Baru..." 
                       class="w-full border border-stone-200 p-3 rounded-xl focus:ring-2 focus:ring-[#521A1A] outline-none" required>
            </div>
            <button type="submit" class="bg-[#521A1A] text-white px-6 py-3 rounded-xl font-semibold hover:bg-black transition-all shadow-md">
                + Tambah Kategori
            </button>
        </form>

        <div class="bg-white rounded-2xl shadow-sm border border-stone-100 overflow-hidden">
            <table class="w-full">
                <thead>
                    <tr class="bg-stone-50 text-stone-600 uppercase text-xs tracking-widest font-bold">
                        <th class="p-5 text-left">Nama Kategori</th>
                        <th class="p-5 text-center">Kelola Individu</th>
                        <th class="p-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach($categories as $row)
                        @php
                            $uri = (string)$row->kategori;
                            $slug = (strpos($uri, '#') !== false) ? substr($uri, strpos($uri, '#') + 1) : basename($uri);
                            $name = ucwords(str_replace('_', ' ', $slug));
                        @endphp
                        <tr class="hover:bg-stone-50 transition-colors">
                            <td class="p-5 font-semibold text-stone-800">{{ $name }}</td>
                            <td class="p-5 text-center">
                                <a href="{{ route('admin.individu.index', $slug) }}" 
                                   class="text-[#521A1A] font-semibold hover:underline text-sm flex items-center justify-center gap-1">
                                   Kelola Isi →
                                </a>
                            </td>
                            <td class="p-5 text-center flex justify-center gap-3">
                                <button onclick="openEditModal('{{ base64_encode($uri) }}', '{{ $name }}')" 
                                        class="px-3 py-1 bg-blue-50 text-blue-600 rounded-lg text-sm hover:bg-blue-100 transition">Edit</button>
                                
                                <form action="{{ route('kategori.destroy', base64_encode($uri)) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1 bg-red-50 text-red-600 rounded-lg text-sm hover:bg-red-100 transition" 
                                            onclick="return confirm('Hapus kategori ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editModal" class="hidden fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50">
    <div class="bg-white p-8 rounded-3xl w-96 shadow-2xl border border-stone-100">
        <h2 class="text-2xl font-bold mb-6 text-stone-800">Edit Kategori</h2>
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

        const modal = document.getElementById('editModal');

        const form = document.getElementById('editForm');

        const input = document.getElementById('editNama');

       

        // Set action form secara dinamis

        form.action = `/admin/kategori/${encodedUri}`;

        input.value = currentName;

       

        modal.classList.remove('hidden');

    }



    function closeEditModal() {

        document.getElementById('editModal').classList.add('hidden');

    }

</script>
@endsection