<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Hasil pemilahan di TPS.
 * sorted_kg = bisa dimanfaatkan, rejected_kg = residu. Total keduanya mengurangi muatan TPS.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sortings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('collection_point_id')->constrained()->restrictOnDelete();
            $table->foreignId('waste_category_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->decimal('sorted_kg', 10, 2);
            $table->decimal('rejected_kg', 10, 2)->default(0);
            $table->dateTime('sorted_at')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sortings');
    }
};
