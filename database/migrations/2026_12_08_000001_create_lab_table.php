<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('lab', function (Blueprint $t) {
            $t->id();
            $t->string('nama')->unique();
            $t->string('kode', 2)->unique();   // 2 huruf kapital, menjadi awalan kode inventaris
            $t->string('keterangan')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('lab'); }
};
