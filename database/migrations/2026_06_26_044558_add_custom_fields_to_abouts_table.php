<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            if (!Schema::hasColumn('abouts', 'subtitle')) $table->string('subtitle')->nullable()->after('id');
            
            // Statistik 1 & 2 (Sudah ada sebelumnya)
            if (!Schema::hasColumn('abouts', 'stat_count_1')) $table->string('stat_count_1')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_label_1')) $table->string('stat_label_1')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_count_2')) $table->string('stat_count_2')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_label_2')) $table->string('stat_label_2')->nullable();

            // TAMBAHKAN STATISTIK 3 & 4 BARU DI BAWAH INI
            if (!Schema::hasColumn('abouts', 'stat_count_3')) $table->string('stat_count_3')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_label_3')) $table->string('stat_label_3')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_count_4')) $table->string('stat_count_4')->nullable();
            if (!Schema::hasColumn('abouts', 'stat_label_4')) $table->string('stat_label_4')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->dropColumn(['subtitle', 'stat_count_1', 'stat_label_1', 'stat_count_2', 'stat_label_2', 'stat_count_3', 'stat_label_3', 'stat_count_4', 'stat_label_4']);
        });
    }
};