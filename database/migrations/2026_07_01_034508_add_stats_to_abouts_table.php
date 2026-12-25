<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            // Menambahkan kolom stat 3 dan 4 setelah stat_label_2 jika ada
            $table->string('stat_count_3', 50)->nullable()->after('stat_label_2');
            $table->string('stat_label_3', 100)->nullable()->after('stat_count_3');
            $table->string('stat_count_4', 50)->nullable()->after('stat_label_3');
            $table->string('stat_label_4', 100)->nullable()->after('stat_count_4');
        });
    }

    public function down(): void
    {
        Schema::table('abouts', function (Blueprint $table) {
            $table->dropColumn(['stat_count_3', 'stat_label_3', 'stat_count_4', 'stat_label_4']);
        });
    }
};