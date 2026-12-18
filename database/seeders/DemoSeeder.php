<?php
namespace Database\Seeders;
use App\Models\{Alat, Kategori, Lab, Peminjaman, Perawatan, User};
use Illuminate\Database\Seeder;
// Data contoh (opsional): php artisan db:seed --class=DemoSeeder
// Jalankan SETELAH: php artisan migrate:fresh --seed
class DemoSeeder extends Seeder {
    public function run(): void {
        $admin = User::where('email', 'admin@lapeace.test')->first();
        $u1 = User::where('email', 'user@lapeace.test')->first();
        $u2 = User::where('email', 'user2@lapeace.test')->first();
        if (!$admin || !$u1 || !$u2 || Lab::count() === 0 || Kategori::count() === 0) {
            $this->command->error('Jalankan dulu: php artisan migrate:fresh --seed');
            return;
        }
        $lab = Lab::pluck('id', 'kode');
        $kat = Kategori::pluck('id', 'awalan');

        // $a(kode lab, awalan kategori, nama, merek, kondisi, status, tahun, serial number)
        $a = function (string $kodeLab, string $awalan, string $nama, ?string $merek, string $kondisi = 'Baik', string $status = 'Tersedia', ?int $thn = 2023, ?string $sn = null) use ($lab, $kat) {
            $l = Lab::find($lab[$kodeLab]);
            $k = Kategori::find($kat[$awalan]);
            return Alat::create([
                'kode_inventaris' => Alat::buatKode($l, $k), 'nama' => $nama, 'lab_id' => $l->id, 'kategori_id' => $k->id,
                'merek' => $merek, 'serial_number' => $sn, 'kondisi' => $kondisi, 'status' => $status, 'tahun_pengadaan' => $thn,
            ]);
        };

        // ---- Lab TKITI
        $tkSwitch = $a('TK', 'NET', 'Switch 8 Port', 'TP-Link', 'Baik', 'Tersedia', 2022, 'TL8P-2201');
        $tkAp = $a('TK', 'NET', 'Access Point UniFi', 'Ubiquiti', 'Rusak Ringan', 'Tersedia', 2023, 'UB-U6-0942');
        $tkRouter = $a('TK', 'NET', 'Router hAP', 'MikroTik', 'Baik', 'Dipinjam', 2022, 'MT-HAP-7731');
        $tkPc1 = $a('TK', 'PC', 'PC Desktop OptiPlex', 'Dell', 'Baik', 'Tersedia', 2022, 'DL7XK2L93');
        $tkPc2 = $a('TK', 'PC', 'PC Desktop ProDesk', 'HP', 'Rusak Ringan', 'Perawatan', 2021, 'HP4RT8821');
        $a('TK', 'KBL', 'Kabel LAN 10 meter', 'Ugreen');
        $a('TK', 'KBL', 'Kabel LAN 5 meter', 'Ugreen');
        $tkMon = $a('TK', 'MON', 'Monitor 24 inci', 'LG', 'Baik', 'Tersedia', 2022, 'LG24-5521');

        // ---- Lab LSD
        $a('SD', 'PC', 'PC Desktop ThinkCentre', 'Lenovo', 'Baik', 'Tersedia', 2023, 'LN-TC-2210');
        $sdPc2 = $a('SD', 'PC', 'PC Desktop Vostro', 'Dell', 'Baik', 'Tersedia', 2022, 'DL-VS-3318');
        $sdLtp1 = $a('SD', 'LTP', 'Laptop Vivobook', 'Asus', 'Baik', 'Tersedia', 2023, 'AS9WQ3310');
        $sdLtp2 = $a('SD', 'LTP', 'Laptop Aspire', 'Acer', 'Rusak Berat', 'Nonaktif', 2020, 'AC-AS-5517');
        $sdKb1 = $a('SD', 'KBD', 'Keyboard K120', 'Logitech');
        $sdKb2 = $a('SD', 'KBD', 'Keyboard K120', 'Logitech', 'Rusak Ringan', 'Perawatan');
        $sdMs1 = $a('SD', 'MSE', 'Mouse B100', 'Logitech');
        $sdMs2 = $a('SD', 'MSE', 'Mouse B100', 'Logitech', 'Baik', 'Dipinjam');

        // ---- Lab LSE
        $sePrj1 = $a('SE', 'PRJ', 'Proyektor EB-X06', 'Epson', 'Baik', 'Dipinjam', 2022, 'EP5LM0042');
        $sePrj2 = $a('SE', 'PRJ', 'Proyektor MX550', 'BenQ', 'Baik', 'Tersedia', 2023, 'BQ-MX-3308');
        $a('SE', 'MON', 'Monitor 22 inci', 'Samsung', 'Baik', 'Tersedia', 2021, 'SM22-7710');
        $a('SE', 'MON', 'Monitor 24 inci', 'Dell', 'Baik', 'Tersedia', 2023, 'DL24-1142');
        $a('SE', 'PC', 'PC Desktop Veriton', 'Acer', 'Baik', 'Tersedia', 2022, 'AC-VT-4409');
        $a('SE', 'KBL', 'Kabel HDMI 5 meter', 'Ugreen');
        $a('SE', 'KBL', 'Kabel VGA 3 meter', 'Baseus');
        $seHdmi = $a('SE', 'KBL', 'Kabel HDMI 10 meter', 'Ugreen', 'Baik', 'Hilang');

        // ---- Lab RDBI
        $rdPc1 = $a('RD', 'PC', 'Workstation Z2', 'HP', 'Baik', 'Tersedia', 2023, 'HP-Z2-9981');
        $a('RD', 'PC', 'Workstation Precision', 'Dell', 'Baik', 'Tersedia', 2023, 'DL-PR-7714');
        $rdLtp = $a('RD', 'LTP', 'Laptop ThinkPad', 'Lenovo', 'Baik', 'Tersedia', 2023, 'LN-TP-6623');
        $a('RD', 'KBD', 'Keyboard Mekanik', 'Rapoo');
        $a('RD', 'MSE', 'Mouse Nirkabel', 'Rapoo');
        $a('RD', 'MON', 'Monitor 27 inci', 'LG', 'Baik', 'Tersedia', 2023, 'LG27-3306');

        // ---- Peminjaman
        // $p(alat, user, keperluan, status, hari mulai, hari rencana kembali, kolom tambahan)
        $p = fn ($alat, $user, $ket, $st, $mulai, $rencana, array $extra = []) => Peminjaman::create(array_merge([
            'alat_id' => $alat->id, 'user_id' => $user->id, 'tanggal_pinjam' => now()->addDays($mulai)->toDateString(),
            'tanggal_kembali_rencana' => now()->addDays($rencana)->toDateString(), 'keperluan' => $ket, 'status' => $st,
        ], $extra));

        $p($tkRouter, $u2, 'Praktikum konfigurasi jaringan.', 'Disetujui', -2, 3);
        $p($sdMs2, $u1, 'Praktikum pemrograman web.', 'Disetujui', -1, 1);
        $p($sePrj1, $u1, 'Presentasi tugas besar.', 'Disetujui', -1, 2, [
            'tanggal_perpanjangan' => now()->addDays(5)->toDateString(), 'alasan_perpanjangan' => 'Dipakai juga untuk seminar proposal.', 'status_perpanjangan' => 'Menunggu',
        ]);
        $p($sdLtp1, $u1, 'Latihan lomba coding.', 'Diajukan', 0, 3);
        $p($sdPc2, $u2, 'Pengerjaan proyek akhir.', 'Diajukan', 0, 4);
        $p($sePrj2, $u2, 'Presentasi kelompok.', 'Ditolak', -3, -2, ['catatan_admin' => 'Proyektor dipakai untuk ujian praktikum.']);
        $p($tkSwitch, $u1, 'Praktikum jaringan komputer.', 'Dibatalkan', -4, -2);
        $p($seHdmi, $u2, 'Presentasi seminar.', 'Hilang', -20, -18, ['kondisi_kembali' => 'Hilang', 'catatan_admin' => 'Tidak dikembalikan sampai batas waktu.']);
        $p($sdKb2, $u1, 'Praktikum jaringan.', 'Dikembalikan', -6, -4, [
            'tanggal_kembali' => now()->subDays(4)->toDateString(), 'kondisi_kembali' => 'Rusak Ringan', 'catatan_admin' => 'Beberapa tombol tidak berfungsi.',
        ]);

        // Riwayat bulan-bulan sebelumnya (supaya diagram aktivitas terisi)
        $pilihan = [$tkPc1, $sdLtp1, $sdKb1, $sdMs1, $tkMon, $rdPc1, $rdLtp];
        foreach ([-35, -40, -66, -70, -75, -100, -130, -135, -160] as $n => $off) {
            $p($pilihan[$n % count($pilihan)], $n % 2 === 0 ? $u1 : $u2, 'Praktikum dan tugas kuliah.', 'Dikembalikan', $off, $off + 2, [
                'tanggal_kembali' => now()->addDays($off + 2)->toDateString(), 'kondisi_kembali' => 'Baik',
            ]);
        }

        // ---- Perawatan
        // $r(alat, pembuat, jenis, deskripsi, status, hari)
        $r = fn ($alat, $oleh, $jenis, $desk, $st, $hari = 0) => Perawatan::create([
            'alat_id' => $alat->id, 'user_id' => $oleh->id, 'tanggal' => now()->addDays($hari)->toDateString(),
            'jenis' => $jenis, 'deskripsi' => $desk, 'status' => $st,
        ]);
        $r($tkPc2, $u1, 'Laporan Kerusakan', 'Komputer sering restart sendiri saat dipakai praktikum.', 'Diproses', -2);
        $r($sdKb2, $admin, 'Laporan Kerusakan', 'Ditemukan Rusak Ringan saat dikembalikan oleh Anggota LaPeace. Catatan: Beberapa tombol tidak berfungsi.', 'Diproses', -4);
        $r($tkAp, $u2, 'Laporan Kerusakan', 'Sinyal sering putus di area lantai 2.', 'Dilaporkan', 0);
        $r($sdLtp2, $admin, 'Perbaikan', 'Motherboard rusak, tidak ekonomis untuk diperbaiki.', 'Selesai', -15);
        foreach ([[-40, 'Servis Rutin'], [-72, 'Perbaikan'], [-105, 'Servis Rutin'], [-140, 'Perbaikan']] as $n => [$off, $jenis]) {
            $r($pilihan[($n + 2) % count($pilihan)], $admin, $jenis, 'Pemeriksaan dan pembersihan berkala.', 'Selesai', $off);
        }
    }
}
