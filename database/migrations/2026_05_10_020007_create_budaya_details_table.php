<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('budaya_details', function (Blueprint $table) {
        $table->id();
        $table->string('individu_id')->unique(); // ID unik penghubung ke Ontologi (contoh: Aji_Janantaka)
        $table->text('deskripsi')->nullable();    // Menyimpan teks deskripsi panjang
        $table->timestamps();                     // Otomatis membuat kolom created_at & updated_at
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budaya_details');
    }
};
