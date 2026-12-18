<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('alat', function (Blueprint $t) {
            $t->id();
            $t->string('kode_inventaris')->unique();      // otomatis: kode lab + awalan kategori + nomor
            $t->string('nama');
            $t->foreignId('lab_id')->constrained('lab')->restrictOnDelete();
            $t->foreignId('kategori_id')->constrained('kategori')->restrictOnDelete();
            $t->string('merek')->nullable();
            $t->string('serial_number')->nullable()->unique();
            $t->string('kondisi')->default('Baik');       // Baik, Rusak Ringan, Rusak Berat
            $t->string('status')->default('Tersedia');    // Tersedia, Dipinjam, Perawatan, Nonaktif, Hilang
            $t->unsignedSmallInteger('tahun_pengadaan')->nullable();
            $t->text('keterangan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('alat'); }
};
