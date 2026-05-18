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
        Schema::create('budaya_galleries', function (Blueprint $table) {
        $table->id();
        $table->string('individu_id'); // Menghubungkan foto ke ID individu
        $table->string('foto_path');   // Menyimpan lokasi file foto di server
        $table->timestamps();
        
        // Menghubungkan relasi (foreign key) ke tabel budaya_details
        $table->foreign('individu_id')->references('individu_id')->on('budaya_details')->onDelete('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('budaya_galleries');
    }
};
