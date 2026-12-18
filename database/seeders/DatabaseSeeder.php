<?php
namespace Database\Seeders;
use App\Models\{Kategori, Lab, User};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
// Data awal: akun, lab, dan kategori. Data alat/peminjaman/perawatan contoh ada di DemoSeeder (opsional).
class DatabaseSeeder extends Seeder {
    public function run(): void {
        // Hash::make mengubah password menjadi hash bcrypt sebelum disimpan
        User::create(['name' => 'Admin LaPeace', 'email' => 'admin@lapeace.test', 'password' => Hash::make('admin123'), 'role' => 'admin']);
        User::create(['name' => 'Anggota LaPeace', 'email' => 'user@lapeace.test', 'password' => Hash::make('user123'), 'role' => 'user']);
        User::create(['name' => 'Anggota LaPeace 2', 'email' => 'user2@lapeace.test', 'password' => Hash::make('user123'), 'role' => 'user']);

        foreach ([['TKITI', 'TK'], ['LSD', 'SD'], ['LSE', 'SE'], ['RDBI', 'RD']] as [$nama, $kode]) {
            Lab::create(['nama' => $nama, 'kode' => $kode, 'keterangan' => 'Laboratorium Jurusan Sistem Informasi']);
        }
        foreach ([['Komputer', 'PC'], ['Laptop', 'LTP'], ['Monitor', 'MON'], ['Keyboard', 'KBD'], ['Mouse', 'MSE'], ['Proyektor', 'PRJ'], ['Kabel', 'KBL'], ['Jaringan', 'NET']] as [$nama, $awalan]) {
            Kategori::create(['nama' => $nama, 'awalan' => $awalan]);
        }
    }
}
