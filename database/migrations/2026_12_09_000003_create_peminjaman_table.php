<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('peminjaman', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alat_id')->constrained('alat')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->date('tanggal_pinjam');
            $t->date('tanggal_kembali_rencana');
            $t->date('tanggal_kembali')->nullable();
            $t->text('keperluan');
            $t->string('status')->default('Diajukan'); // Diajukan, Disetujui, Ditolak, Dikembalikan, Hilang, Dibatalkan
            $t->string('kondisi_kembali')->nullable();  // Baik, Rusak Ringan, Rusak Berat, Hilang
            $t->string('catatan_admin')->nullable();
            // Perpanjangan (diajukan user, diputuskan admin)
            $t->date('tanggal_perpanjangan')->nullable();
            $t->string('alasan_perpanjangan')->nullable();
            $t->string('status_perpanjangan')->nullable(); // Menunggu, Disetujui, Ditolak
            $t->string('catatan_perpanjangan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('peminjaman'); }
};
