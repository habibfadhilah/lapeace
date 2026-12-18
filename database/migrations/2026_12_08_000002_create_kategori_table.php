<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('kategori', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->string('awalan', 4)->unique(); // 2-4 huruf kapital, bagian dari kode inventaris
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('kategori'); }
};
