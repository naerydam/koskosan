
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penyewa_id')
                  ->constrained('penyewas')
                  ->restrictOnDelete();

            $table->foreignId('kamar_id')
                  ->constrained('kamars')
                  ->restrictOnDelete();

            $table->string('bulan');
            $table->year('tahun');
            $table->decimal('nominal', 12, 2);

            $table->date('tanggal_tagihan');
            $table->date('tanggal_jatuh_tempo');

            $table->enum('status', [
                'Belum Dibayar',
                'Menunggu Verifikasi',
                'Lunas'
            ])->default('Belum Dibayar');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
