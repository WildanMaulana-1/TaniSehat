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

            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->string('plant', 50);
            $table->string('image_path');

            // Diisi setelah analisis AI berhasil.
            $table->string('predicted_disease')->nullable();
            $table->decimal('confidence', 5, 2)->nullable();
            $table->text('recommendation')->nullable();

            $table->string('status', 20)->default('pending');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('diagnoses');
    }
};
