<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Alat extends Model {
    protected $table = 'alat';
    protected $guarded = [];
    const KONDISI = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    const STATUS = ['Tersedia', 'Dipinjam', 'Perawatan', 'Nonaktif', 'Hilang'];
    // "Dipinjam" tidak boleh dipilih manual: hanya berubah lewat alur Peminjaman.
    const STATUS_FORM = ['Tersedia', 'Perawatan', 'Nonaktif', 'Hilang'];

    // Kode otomatis: kode lab + awalan kategori + nomor 3 digit. Contoh: TKKBD001, SDMSE012.
    // Nomor dihitung terpisah untuk setiap kombinasi lab dan kategori.
    public static function buatKode(Lab $lab, Kategori $kategori): string {
        $awalan = $lab->kode . $kategori->awalan;
        $terbesar = 0;
        foreach (self::where('kode_inventaris', 'like', $awalan . '%')->pluck('kode_inventaris') as $kode) {
            if (preg_match('/^' . preg_quote($awalan, '/') . '(\d+)$/', $kode, $m)) $terbesar = max($terbesar, (int) $m[1]);
        }
        return sprintf('%s%03d', $awalan, $terbesar + 1);
    }
    public function lab() { return $this->belongsTo(Lab::class, 'lab_id'); }
    public function kategori() { return $this->belongsTo(Kategori::class, 'kategori_id'); }
    public function peminjaman() { return $this->hasMany(Peminjaman::class, 'alat_id'); }
    public function perawatan() { return $this->hasMany(Perawatan::class, 'alat_id'); }
}
