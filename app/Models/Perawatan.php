<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Perawatan extends Model {
    protected $table = 'perawatan';
    protected $guarded = [];
    const JENIS = ['Laporan Kerusakan', 'Servis Rutin', 'Perbaikan'];
    const STATUS = ['Dilaporkan', 'Diproses', 'Selesai'];
    public function alat() { return $this->belongsTo(Alat::class, 'alat_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
