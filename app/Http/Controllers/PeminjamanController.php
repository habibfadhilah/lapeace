<?php
namespace App\Http\Controllers;
use App\Models\{Alat, Kategori, Lab, Peminjaman, Perawatan};
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class PeminjamanController extends Controller {
    private function admin(): bool { return auth()->user()->isAdmin(); }
    private function milik(Peminjaman $p): bool { return $p->user_id === auth()->id(); }
    // User hanya boleh mengubah/membatalkan miliknya selama status masih "Diajukan"
    private function bolehUbahUser(Peminjaman $p): bool { return !$this->admin() && $this->milik($p) && $p->status === 'Diajukan'; }
    // Alat hanya bisa diajukan kalau berstatus Tersedia dan belum ada pengajuan lain yang menunggu
    private function tersedia(Alat $alat, ?int $kecuali = null): bool {
        if ($alat->status !== 'Tersedia') return false;
        return !$alat->peminjaman()->where('status', 'Diajukan')->when($kecuali, fn ($q) => $q->where('id', '!=', $kecuali))->exists();
    }
    private function daftarAlat(?int $kecuali = null) {
        return Alat::with(['lab', 'kategori'])->where('status', 'Tersedia')
            ->whereDoesntHave('peminjaman', fn ($q) => $q->where('status', 'Diajukan')->when($kecuali, fn ($w) => $w->where('id', '!=', $kecuali)))
            ->orderBy('nama')->get();
    }
    private function pilihanForm(?int $kecuali = null) {
        return ['alat' => $this->daftarAlat($kecuali), 'labs' => Lab::orderBy('nama')->get(), 'kategoris' => Kategori::orderBy('nama')->get()];
    }
    private function rules(bool $baru = false) {
        return [
            'alat_id' => 'required|exists:alat,id',
            'tanggal_pinjam' => 'required|date' . ($baru ? '|after_or_equal:today' : ''),
            'tanggal_kembali_rencana' => 'required|date|after_or_equal:tanggal_pinjam',
            'keperluan' => 'required',
        ];
    }
    public function index() {
        $q = Peminjaman::with(['alat.lab', 'user'])->latest();
        if (!$this->admin()) $q->where('user_id', auth()->id());
        return view('peminjaman.index', ['items' => $q->paginate(10)]);
    }
    public function create() {
        abort_if($this->admin(), 403, 'Pengajuan peminjaman dibuat oleh User. Admin hanya memproses pengajuan.');
        return view('peminjaman.form', ['item' => new Peminjaman(['tanggal_pinjam' => now()->toDateString()]), 'perpanjang' => false] + $this->pilihanForm());
    }
    public function store(Request $r) {
        abort_if($this->admin(), 403, 'Pengajuan peminjaman dibuat oleh User. Admin hanya memproses pengajuan.');
        $d = $r->validate($this->rules(true), Pesan::pesan(), Pesan::atribut());
        if (!$this->tersedia(Alat::findOrFail($d['alat_id']))) {
            return back()->withInput()->with('err', 'Alat ini sedang tidak tersedia atau sudah diajukan.');
        }
        $d['user_id'] = auth()->id();
        Peminjaman::create($d);
        return redirect()->route('peminjaman.index')->with('ok', 'Pengajuan peminjaman berhasil dibuat.');
    }
    public function edit(Peminjaman $peminjaman) {
        if ($this->admin()) {
            abort_unless($peminjaman->status === 'Disetujui', 403, 'Admin hanya bisa memperpanjang peminjaman yang sedang berjalan.');
            return view('peminjaman.form', ['item' => $peminjaman, 'perpanjang' => true, 'alat' => collect(), 'labs' => collect(), 'kategoris' => collect()]);
        }
        abort_unless($this->bolehUbahUser($peminjaman), 403, 'Anda tidak berhak mengubah data ini.');
        return view('peminjaman.form', ['item' => $peminjaman, 'perpanjang' => false] + $this->pilihanForm($peminjaman->id));
    }
    public function update(Request $r, Peminjaman $peminjaman) {
        if ($this->admin()) {
            // Admin: hanya memperpanjang rencana tanggal kembali secara langsung
            abort_unless($peminjaman->status === 'Disetujui', 403, 'Admin hanya bisa memperpanjang peminjaman yang sedang berjalan.');
            $d = $r->validate(['tanggal_kembali_rencana' => 'required|date|after_or_equal:' . $peminjaman->tanggal_pinjam], Pesan::pesan(), Pesan::atribut());
            $peminjaman->update($d);
            return redirect()->route('peminjaman.index')->with('ok', 'Rencana tanggal kembali diperbarui.');
        }
        abort_unless($this->bolehUbahUser($peminjaman), 403, 'Anda tidak berhak mengubah data ini.');
        $d = $r->validate($this->rules(), Pesan::pesan(), Pesan::atribut());
        if (!$this->tersedia(Alat::findOrFail($d['alat_id']), $peminjaman->id)) {
            return back()->withInput()->with('err', 'Alat ini sedang tidak tersedia atau sudah diajukan.');
        }
        $peminjaman->update($d);
        return redirect()->route('peminjaman.index')->with('ok', 'Pengajuan berhasil diperbarui.');
    }
    // User membatalkan pengajuan sendiri (riwayat tetap tersimpan dengan status Dibatalkan)
    public function batalkan(Peminjaman $peminjaman) {
        abort_unless($this->bolehUbahUser($peminjaman), 403, 'Pengajuan ini tidak bisa dibatalkan.');
        $peminjaman->update(['status' => 'Dibatalkan']);
        return back()->with('ok', 'Pengajuan dibatalkan.');
    }
    // Hanya Admin yang bisa menghapus riwayat (User tidak bisa menghapus)
    public function destroy(Peminjaman $peminjaman) {
        abort_unless($this->admin() && in_array($peminjaman->status, ['Dikembalikan', 'Ditolak', 'Dibatalkan']), 403, 'Data ini tidak bisa dihapus pada statusnya sekarang.');
        $peminjaman->delete();
        return back()->with('ok', 'Data peminjaman berhasil dihapus.');
    }
    // ---------- Perpanjangan oleh User
    public function ajukanPerpanjangan(Request $r, Peminjaman $peminjaman) {
        abort_unless(!$this->admin() && $this->milik($peminjaman) && $peminjaman->status === 'Disetujui', 403, 'Perpanjangan hanya untuk peminjaman Anda yang sedang berjalan.');
        if ($peminjaman->status_perpanjangan === 'Menunggu') return back()->with('err', 'Masih ada permintaan perpanjangan yang menunggu keputusan admin.');
        $d = $r->validate([
            'tanggal_perpanjangan' => 'required|date|after:' . $peminjaman->tanggal_kembali_rencana,
            'alasan_perpanjangan' => 'required|max:255',
        ], Pesan::pesan(), Pesan::atribut());
        $peminjaman->update($d + ['status_perpanjangan' => 'Menunggu', 'catatan_perpanjangan' => null]);
        return back()->with('ok', 'Permintaan perpanjangan dikirim ke admin.');
    }
    // ---------- Aksi khusus Admin (route dilindungi middleware AdminOnly)
    public function setujui(Peminjaman $peminjaman) {
        if ($peminjaman->status !== 'Diajukan') return back()->with('err', 'Pengajuan ini sudah diproses.');
        if ($peminjaman->alat->status !== 'Tersedia') return back()->with('err', 'Alat sedang tidak tersedia, tidak bisa disetujui.');
        DB::transaction(function () use ($peminjaman) {
            $peminjaman->update(['status' => 'Disetujui']);
            $peminjaman->alat->update(['status' => 'Dipinjam']);
        });
        return back()->with('ok', 'Peminjaman disetujui, status alat menjadi Dipinjam.');
    }
    public function tolak(Request $r, Peminjaman $peminjaman) {
        if ($peminjaman->status !== 'Diajukan') return back()->with('err', 'Pengajuan ini sudah diproses.');
        $d = $r->validate(['catatan_admin' => 'required|max:255'], Pesan::pesan(), Pesan::atribut());
        $peminjaman->update(['status' => 'Ditolak', 'catatan_admin' => $d['catatan_admin']]);
        return back()->with('ok', 'Pengajuan ditolak.');
    }
    public function setujuiPerpanjangan(Peminjaman $peminjaman) {
        if ($peminjaman->status !== 'Disetujui' || $peminjaman->status_perpanjangan !== 'Menunggu') return back()->with('err', 'Tidak ada permintaan perpanjangan yang menunggu.');
        $peminjaman->update(['tanggal_kembali_rencana' => $peminjaman->tanggal_perpanjangan, 'status_perpanjangan' => 'Disetujui']);
        return back()->with('ok', 'Perpanjangan disetujui, rencana tanggal kembali diperbarui.');
    }
    public function tolakPerpanjangan(Request $r, Peminjaman $peminjaman) {
        if ($peminjaman->status !== 'Disetujui' || $peminjaman->status_perpanjangan !== 'Menunggu') return back()->with('err', 'Tidak ada permintaan perpanjangan yang menunggu.');
        $d = $r->validate(['catatan_perpanjangan' => 'required|max:255'], Pesan::pesan(), Pesan::atribut());
        $peminjaman->update(['status_perpanjangan' => 'Ditolak', 'catatan_perpanjangan' => $d['catatan_perpanjangan']]);
        return back()->with('ok', 'Permintaan perpanjangan ditolak.');
    }
    public function kembalikan(Request $r, Peminjaman $peminjaman) {
        if ($peminjaman->status !== 'Disetujui') return back()->with('err', 'Hanya peminjaman berstatus Disetujui yang bisa diproses pengembaliannya.');
        $d = $r->validate(['kondisi_kembali' => ['required', Rule::in(Peminjaman::KONDISI_KEMBALI)], 'catatan' => 'nullable|max:255'], Pesan::pesan(), Pesan::atribut());
        $kondisi = $d['kondisi_kembali'];
        $catatan = $d['catatan'] ?? null;
        $pesan = 'Alat dikembalikan dalam kondisi Baik, status alat kembali Tersedia.';
        // Permintaan perpanjangan yang masih menunggu otomatis ditutup
        $tutup = $peminjaman->status_perpanjangan === 'Menunggu' ? ['status_perpanjangan' => 'Ditolak', 'catatan_perpanjangan' => 'Alat sudah dikembalikan.'] : [];
        DB::transaction(function () use ($peminjaman, $kondisi, $catatan, $tutup, &$pesan) {
            $alat = $peminjaman->alat;
            if ($kondisi === 'Hilang') {
                $peminjaman->update(['status' => 'Hilang', 'kondisi_kembali' => 'Hilang', 'catatan_admin' => $catatan] + $tutup);
                $alat->update(['status' => 'Hilang']);
                $pesan = 'Peminjaman dicatat sebagai Hilang, status alat menjadi Hilang.';
                return;
            }
            $peminjaman->update(['status' => 'Dikembalikan', 'tanggal_kembali' => now()->toDateString(), 'kondisi_kembali' => $kondisi, 'catatan_admin' => $catatan] + $tutup);
            if ($kondisi === 'Baik') {
                $alat->update(['kondisi' => 'Baik', 'status' => 'Tersedia']);
                return;
            }
            // Rusak: kondisi alat diperbarui, status Perawatan, laporan perawatan dibuat otomatis
            $alat->update(['kondisi' => $kondisi, 'status' => 'Perawatan']);
            Perawatan::create([
                'alat_id' => $alat->id, 'user_id' => auth()->id(), 'tanggal' => now()->toDateString(),
                'jenis' => 'Laporan Kerusakan', 'status' => 'Diproses',
                'deskripsi' => "Ditemukan {$kondisi} saat dikembalikan oleh {$peminjaman->user->name}." . ($catatan ? " Catatan: {$catatan}" : ''),
            ]);
            $pesan = "Alat dikembalikan dalam kondisi {$kondisi}. Status alat menjadi Perawatan dan laporan perawatan dibuat otomatis.";
        });
        return back()->with('ok', $pesan);
    }
    public function bersihkan() {
        $jumlah = Peminjaman::whereIn('status', ['Dikembalikan', 'Ditolak', 'Dibatalkan'])->delete();
        return back()->with('ok', "{$jumlah} riwayat peminjaman dibersihkan.");
    }
}
