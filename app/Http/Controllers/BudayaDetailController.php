<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BudayaDetail;
use App\Models\BudayaGallery;
use Illuminate\Support\Facades\Storage;

class BudayaDetailController 
{
        
    // 1. READ: Menampilkan Halaman Detail Kebudayaan
    public function show($id)
    {
        // Ubah ID (Aci_Sanghyang_Grodog) menjadi nama ber-spasi untuk judul halaman
        $nama = str_replace('_', ' ', $id);

        // Cari data deskripsi dan galeri foto dari database lokal
        $detail = BudayaDetail::with('galleries')->where('individu_id', $id)->first();

        return view('kebudayaan.detail', [
            'id' => $id,
            'nama' => $nama,
            'detail' => $detail
        ]);
    }

    // 2. EDIT: Menampilkan Form Edit Deskripsi & Foto
    public function edit($id)
    {
        $nama = str_replace('_', ' ', $id);
        
        // Ambil data detail, jika belum ada di database, buat baris kosong baru secara otomatis
        $detail = BudayaDetail::with('galleries')->firstOrCreate(
            ['individu_id' => $id],
            ['deskripsi' => '']
        );

        return view('kebudayaan.edit', [
            'id' => $id,
            'nama' => $nama,
            'detail' => $detail
        ]);
    }

    // 3. UPDATE / CREATE: Memproses Penyimpanan Data dari Form
    public function update(Request $request, $id)
    {
        $request->validate([
            'deskripsi' => 'nullable|string',
             'jenis_kebudayaan' => 'nullable|string|in:Berwujud,Tidak Berwujud',
            'fotos.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048' // Batas ukuran 2MB per gambar
        ]);

        // Simpan deskripsi baru ke database
        $detail = BudayaDetail::updateOrCreate(
            ['individu_id' => $id],
            ['deskripsi' => $request->deskripsi,  'jenis_kebudayaan' => $request->jenis_kebudayaan]
        );

        // Jika user memilih file gambar untuk diunggah
        if ($request->hasFile('fotos')) {
            foreach ($request->file('fotos') as $file) {
                // Simpan fisik file gambar ke folder public storage
                $path = $file->store('galeri_budaya', 'public');

                // Simpan path lokasi file gambar ke database
                BudayaGallery::create([
                    'individu_id' => $id,
                    'foto_path' => $path
                ]);
            }
        }

        return redirect()->route('budaya.detail', $id)->with('success', 'Data kebudayaan berhasil diperbarui!');
    }

    // 4. DELETE FOTO: Menghapus foto tertentu dari galeri
    public function destroyGallery($gallery_id)
    {
        $gallery = BudayaGallery::findOrFail($gallery_id);
        
        // Hapus file fisik dari storage agar penyimpanan laptop Anda tidak penuh
        if (Storage::disk('public')->exists($gallery->foto_path)) {
            Storage::disk('public')->delete($gallery->foto_path);
        }

        // Hapus data dari database
        $gallery->delete();

        return back()->with('success', 'Foto berhasil dihapus.');
    }
}