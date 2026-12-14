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
    Schema::table('films', function (Blueprint $table) {
        $table->unsignedSmallInteger('durasi')->nullable()->after('tahun_rilis');
        $table->string('rating_usia', 5)->default('SU')->after('durasi');
        $table->string('status', 20)->default('sedang_tayang')->after('rating_usia');
        $table->string('jam_tayang')->nullable()->after('status');
        $table->string('trailer')->nullable()->after('jam_tayang');
    });
}

public function down(): void
{
    Schema::table('films', function (Blueprint $table) {
        $table->dropColumn(['durasi', 'rating_usia', 'status', 'jam_tayang', 'trailer']);
    });
}
};
