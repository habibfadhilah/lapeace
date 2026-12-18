<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Peminjaman extends Model {
    protected $table = 'peminjaman';
    protected $guarded = [];
    const KONDISI_KEMBALI = ['Baik', 'Rusak Ringan', 'Rusak Berat', 'Hilang'];
    public function alat() { return $this->belongsTo(Alat::class, 'alat_id'); }
    public function user() { return $this->belongsTo(User::class); }
}
