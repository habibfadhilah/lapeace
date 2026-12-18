<?php
namespace App\Support;
// Pesan validasi dalam Bahasa Indonesia (dipakai di semua $request->validate()).
class Pesan {
    public static function pesan(): array {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'regex' => 'Format :attribute tidak valid.',
            'in' => 'Pilihan :attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
            'date' => ':attribute bukan tanggal yang valid.',
            'integer' => ':attribute harus berupa angka.',
            'email' => 'Format :attribute tidak valid.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'max.string' => ':attribute maksimal :max karakter.',
            'min.string' => ':attribute minimal :min karakter.',
            'max.numeric' => ':attribute maksimal :max.',
            'min.numeric' => ':attribute minimal :min.',
            'after' => ':attribute harus setelah :date.',
            'after_or_equal' => ':attribute tidak boleh sebelum :date.',
            'email.unique' => 'Email sudah terdaftar.',
            'serial_number.unique' => 'Serial number sudah terdaftar pada alat lain.',
            'kode.regex' => 'Kode lab harus 2 huruf kapital (A-Z).',
            'awalan.regex' => 'Awalan harus 2 sampai 4 huruf kapital (A-Z).',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_kembali_rencana.after_or_equal' => 'Rencana tanggal kembali tidak boleh sebelum tanggal pinjam.',
            'tanggal_perpanjangan.after' => 'Tanggal perpanjangan harus setelah rencana tanggal kembali saat ini.',
        ];
    }
    public static function atribut(): array {
        return [
            'nama' => 'Nama', 'kode' => 'Kode lab', 'awalan' => 'Awalan kode', 'keterangan' => 'Keterangan',
            'lab_id' => 'Lab', 'kategori_id' => 'Kategori', 'merek' => 'Merek', 'serial_number' => 'Serial number',
            'kondisi' => 'Kondisi', 'status' => 'Status', 'tahun_pengadaan' => 'Tahun pengadaan', 'jumlah' => 'Jumlah unit',
            'alat_id' => 'Alat', 'tanggal_pinjam' => 'Tanggal pinjam', 'tanggal_kembali_rencana' => 'Rencana tanggal kembali',
            'keperluan' => 'Keperluan', 'tanggal' => 'Tanggal', 'jenis' => 'Jenis', 'deskripsi' => 'Deskripsi',
            'kondisi_alat' => 'Kondisi alat', 'kondisi_kembali' => 'Kondisi saat dikembalikan', 'catatan' => 'Catatan',
            'catatan_admin' => 'Alasan', 'catatan_perpanjangan' => 'Alasan penolakan',
            'tanggal_perpanjangan' => 'Tanggal perpanjangan', 'alasan_perpanjangan' => 'Alasan perpanjangan',
            'name' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'password_lama' => 'Password lama',
        ];
    }
}
