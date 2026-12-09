<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * TPS (Tempat Penampungan Sementara).
 * Muatan saat ini TIDAK disimpan: dihitung dari total pengumpulan dikurangi total pemilahan,
 * sehingga selalu konsisten dengan data transaksi.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('collection_points', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100)->unique();
            $table->string('location', 150);
            $table->decimal('capacity_kg', 10, 2);
            $table->boolean('active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('collection_points');
    }
};
