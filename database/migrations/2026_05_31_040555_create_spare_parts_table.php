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
        Schema::create('spare_parts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_id')->constrained()->onDelete('cascade');
            $table->string('sku')->unique();
            $table->string('nama_part');
            $table->string('kategori'); // Engine, Brake, Tire, Oil, etc
            $table->integer('stok');
            $table->decimal('harga_beli', 15, 2);
            $table->decimal('harga_jual', 15, 2);
            
            // TAMBAHAN KOLOM BARU:
            $table->text('deskripsi')->nullable(); // Untuk menyimpan deskripsi produk
            $table->string('icon')->nullable();      // Untuk menyimpan path/nama file gambar ikon
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('spare_parts');
    }
};