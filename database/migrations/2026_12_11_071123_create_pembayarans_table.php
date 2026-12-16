<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('tagihan_id')
                  ->constrained('tagihans')
                  ->restrictOnDelete();

            $table->decimal('jumlah', 12, 2);

            $table->string('bukti_bayar');

            $table->enum('status', [
                'Menunggu Verifikasi',
                'Terverifikasi',
                'Ditolak'
            ])->default('Menunggu Verifikasi');

            $table->text('catatan')->nullable();

            $table->date('tanggal_bayar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayarans');
    }
};
