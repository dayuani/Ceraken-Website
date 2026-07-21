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
        // Sesuaikan 'details' dengan nama tabel Anda di database
        Schema::table('details', function (Blueprint $table) {
            // Menambahkan kolom jenis_kebudayaan setelah kolom deskripsi
            $table->string('jenis_kebudayaan')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::table('details', function (Blueprint $table) {
            $table->dropColumn('jenis_kebudayaan');
        });
    }
};
