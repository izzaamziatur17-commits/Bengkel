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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique();
            $table->unsignedBigInteger('workshop_id'); // Wajib ada untuk memisahkan data per-bengkel
            $table->unsignedBigInteger('user_id')->nullable(); // Kolom user_id yang sempat memicu error kemarin
            $table->string('nama_pelanggan');
            $table->string('plat_kendaraan')->nullable();
            $table->date('tanggal');
            $table->string('status')->default('pending'); // 'completed' atau 'pending'
            $table->decimal('total', 15, 2)->default(0);
            $table->timestamps();

            // Foreign key constraints
            $table->foreign('workshop_id')->references('id')->on('workshops')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};