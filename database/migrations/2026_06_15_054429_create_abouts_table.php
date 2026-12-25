<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('abouts', function (Blueprint $table) {
            $table->id();
            $table->string('subtitle')->nullable(); // Teks Badge Atas
            $table->string('title');                // Judul Utama
            $table->text('description');            // Deskripsi Utama
            $table->string('image')->nullable();    // Foto Utama (Banner)
            
            // Bubble Counter Statistik
            $table->string('stat_count_1')->nullable();
            $table->string('stat_label_1')->nullable();
            $table->string('stat_count_2')->nullable();
            $table->string('stat_label_2')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('abouts');
    }
};