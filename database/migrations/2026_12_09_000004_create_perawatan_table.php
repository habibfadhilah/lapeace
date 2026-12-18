<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('perawatan', function (Blueprint $t) {
            $t->id();
            $t->foreignId('alat_id')->constrained('alat')->cascadeOnDelete();
            $t->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $t->date('tanggal');
            $t->string('jenis');
            $t->text('deskripsi');
            $t->string('status')->default('Dilaporkan');
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('perawatan'); }
};
