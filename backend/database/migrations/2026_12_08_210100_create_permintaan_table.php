<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan', function (Blueprint $table) {
            $table->id();
            $table->string('nomor', 20)->unique();
            $table->string('judul', 200);
            $table->enum('jenis', ['aplikasi_baru', 'pengembangan_fitur', 'perbaikan_bug']);
            $table->text('deskripsi');
            $table->date('target_tanggal');
            $table->enum('prioritas', ['rendah', 'sedang', 'tinggi'])->nullable()->index();
            $table->enum('status', ['diajukan', 'diverifikasi', 'ditolak', 'disetujui', 'dikerjakan', 'selesai'])
                ->default('diajukan')->index();
            $table->foreignId('perangkat_daerah_id')->constrained('perangkat_daerah')->restrictOnDelete();
            $table->foreignId('pemohon_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('developer_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index('jenis');
            $table->index('target_tanggal');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan');
    }
};
