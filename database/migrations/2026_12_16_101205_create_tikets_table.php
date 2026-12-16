<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tiket', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket', 30)->unique();
            $table->foreignId('pelapor_id')->constrained('pelapor')->cascadeOnDelete();
            $table->foreignId('kategori_id')->constrained('kategori_tiket')->restrictOnDelete();
            $table->foreignId('teknisi_id')->nullable()->constrained('teknisi')->nullOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->default('sedang')->index();
            $table->enum('status', ['open', 'proses', 'selesai', 'ditutup'])->default('open')->index();
            $table->string('lampiran')->nullable();
            $table->timestamps();

            $table->index(['status', 'prioritas']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tiket');
    }
};