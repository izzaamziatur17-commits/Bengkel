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
        Schema::table('spare_parts', function (Blueprint $table) {
            // Menambahkan kolom deskripsi setelah harga_jual (nullable artinya boleh kosong)
            $table->text('deskripsi')->nullable()->after('harga_jual');
            // Menambahkan kolom icon untuk menyimpan path foto/gambar suku cadang
            $table->string('icon')->nullable()->after('deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spare_parts', function (Blueprint $table) {
            $table->dropColumn(['deskripsi', 'icon']);
        });
    }
};