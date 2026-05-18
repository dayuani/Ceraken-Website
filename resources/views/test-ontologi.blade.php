@extends('layouts.app')

@section('content')
<section class="min-h-screen bg-gray-50 py-20 px-6">
    <div class="max-w-5xl mx-auto bg-white p-8 rounded-2xl shadow-sm border border-gray-200">
        <div class="flex justify-between items-center mb-8">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Debug Data Ontologi</h1>
                <p class="text-gray-500">Menampilkan semua individu dari class Kebudayaan & Wilayah</p>
            </div>
            <div class="px-4 py-2 bg-green-100 text-green-700 rounded-full text-sm font-bold">
                Fuseki Connected
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b-2 border-gray-100">
                        <th class="py-4 px-2 text-[#521A1A]">Subjek (URI)</th>
                        <th class="py-4 px-2 text-[#521A1A]">Label/Nama</th>
                        <th class="py-4 px-2 text-[#521A1A]">Class</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $row)
                    <tr class="border-b border-gray-50 hover:bg-stone-50">
                        <td class="py-4 px-2 text-xs font-mono text-blue-600 truncate max-w-xs">
                            {{ $row->individu }}
                        </td>
                        <td class="py-4 px-2 font-semibold text-gray-800">
                            {{ $row->label ?? 'Tidak ada label' }}
                        </td>
                        <td class="py-4 px-2">
                            <span class="px-3 py-1 bg-stone-200 text-stone-700 rounded-md text-xs uppercase font-bold">
                                {{ basename($row->class) }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if(count($data) == 0)
            <div class="text-center py-10">
                <p class="text-gray-400 italic">Data kosong. Pastikan Anda sudah mengupload file .owl ke dataset 'ceraken_db' di Fuseki.</p>
            </div>
        @endif
    </div>
</section>
@endsection