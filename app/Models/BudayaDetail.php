<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudayaDetail extends Model
{
    // Mengizinkan kolom ini diisi saat form disimpan
    protected $fillable = ['individu_id', 'deskripsi'];

    // Relasi One-to-Many ke Galeri (Satu detail memiliki banyak foto)
    public function galleries()
    {
        return $this->hasMany(BudayaGallery::class, 'individu_id', 'individu_id');
    }
}