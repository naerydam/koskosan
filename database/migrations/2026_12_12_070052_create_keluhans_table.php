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
        Schema::create('keluhans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewa_id')
              ->constrained('penyewas')
              ->restrictOnDelete();

            $table->string('judul');
            $table->text('deskripsi');
            $table->string('foto')->nullable();

            $table->enum('status', [
            'Diajukan',
            'Diproses',
            'Selesai'
            ])->default('Diajukan');

            $table->text('tanggapan')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keluhans');
    }
};
