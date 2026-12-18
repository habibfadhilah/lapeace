<?php
namespace App\Http\Controllers;
use App\Models\{Alat, Perawatan};
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class PerawatanController extends Controller {
    private function admin(): bool { return auth()->user()->isAdmin(); }
    // Admin: kelola semua. User: hanya laporan miliknya, dan hanya selama status masih "Dilaporkan".
    private function guard(Perawatan $p) {
        abort_unless($this->admin() || ($p->user_id === auth()->id() && $p->status === 'Dilaporkan'), 403, 'Anda tidak berhak mengubah data ini.');
    }
    private function rules() {
        $r = ['alat_id' => 'required|exists:alat,id', 'tanggal' => 'required|date', 'deskripsi' => 'required'];
        if ($this->admin()) {
            $r['jenis'] = ['required', Rule::in(Perawatan::JENIS)];
            $r['status'] = ['required', Rule::in(Perawatan::STATUS)];
            $r['kondisi_alat'] = ['nullable', 'required_if:status,Diproses', 'required_if:status,Selesai', Rule::in(Alat::KONDISI)];
        }
        return $r;
    }
    private function daftarAlat() { return Alat::with('lab')->orderBy('nama')->get(); }
    // Pembaruan otomatis kondisi/status alat (hanya dipicu oleh Admin)
    //  Diproses -> kondisi alat sesuai pemeriksaan, status Perawatan
    //  Selesai  -> kondisi alat setelah perawatan; Rusak Berat = Nonaktif, selain itu Tersedia
    private function sinkron(Perawatan $p, ?string $kondisi): ?string {
        if (!$kondisi || !in_array($p->status, ['Diproses', 'Selesai'])) return null;
        $alat = $p->alat;
        if (in_array($alat->status, ['Dipinjam', 'Hilang'])) {
            return "Catatan: kondisi dan status alat tidak diubah karena alat sedang {$alat->status}.";
        }
        if ($p->status === 'Diproses') {
            $alat->update(['kondisi' => $kondisi, 'status' => 'Perawatan']);
        } else {
            $alat->update(['kondisi' => $kondisi, 'status' => $kondisi === 'Rusak Berat' ? 'Nonaktif' : 'Tersedia']);
        }
        return null;
    }
    public function index() {
        $q = Perawatan::with(['alat.lab', 'user'])->latest();
        if (!$this->admin()) $q->where('user_id', auth()->id());
        return view('perawatan.index', ['items' => $q->paginate(10)]);
    }
    public function create() { return view('perawatan.form', ['item' => new Perawatan(['tanggal' => now()->toDateString(), 'status' => 'Dilaporkan', 'jenis' => 'Laporan Kerusakan']), 'alat' => $this->daftarAlat()]); }
    public function store(Request $r) {
        $d = $r->validate($this->rules(), Pesan::pesan(), Pesan::atribut());
        $kondisi = $d['kondisi_alat'] ?? null;
        unset($d['kondisi_alat']);
        if (!$this->admin()) { $d['jenis'] = 'Laporan Kerusakan'; $d['status'] = 'Dilaporkan'; }
        $d['user_id'] = auth()->id();
        $p = Perawatan::create($d);
        $info = $this->admin() ? $this->sinkron($p, $kondisi) : null;
        return redirect()->route('perawatan.index')->with('ok', 'Data perawatan berhasil ditambahkan.' . ($info ? " {$info}" : ''));
    }
    public function edit(Perawatan $perawatan) { $this->guard($perawatan); return view('perawatan.form', ['item' => $perawatan, 'alat' => $this->daftarAlat()]); }
    public function update(Request $r, Perawatan $perawatan) {
        $this->guard($perawatan);
        $d = $r->validate($this->rules(), Pesan::pesan(), Pesan::atribut());
        $kondisi = $d['kondisi_alat'] ?? null;
        unset($d['kondisi_alat']);
        if (!$this->admin()) $d['jenis'] = 'Laporan Kerusakan';
        $perawatan->update($d);
        $info = $this->admin() ? $this->sinkron($perawatan->fresh(), $kondisi) : null;
        return redirect()->route('perawatan.index')->with('ok', 'Data perawatan berhasil diperbarui.' . ($info ? " {$info}" : ''));
    }
    public function destroy(Perawatan $perawatan) { $this->guard($perawatan); $perawatan->delete(); return back()->with('ok', 'Data perawatan berhasil dihapus.'); }
}
