<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('diagnoses', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name')->nullable();
            $table->integer('age')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->json('symptoms'); // Menyimpan gejala yang dipilih
            $table->json('matched_rules'); // Menyimpan aturan yang cocok
            $table->string('result_disease')->nullable(); // Hasil diagnosis
            $table->decimal('confidence_level', 5, 2)->nullable(); // Tingkat kepercayaan
            $table->text('recommendation')->nullable(); // Rekomendasi
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};