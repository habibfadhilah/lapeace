<?php
namespace App\Http\Controllers;
use App\Models\{Alat, Kategori, Lab};
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
class AlatController extends Controller {
    private function rules($id = null) {
        return [
            'nama' => 'required|max:150',
            'lab_id' => 'required|exists:lab,id',
            'kategori_id' => 'required|exists:kategori,id',
            'merek' => 'nullable|max:100',
            'serial_number' => ['nullable', 'max:100', Rule::unique('alat', 'serial_number')->ignore($id)],
            'kondisi' => ['required', Rule::in(Alat::KONDISI)],
            'status' => ['required', Rule::in(Alat::STATUS_FORM)],
            'tahun_pengadaan' => 'nullable|integer|min:1990|max:' . date('Y'),
            'keterangan' => 'nullable',
        ];
    }
    private function pilihan() { return ['labs' => Lab::orderBy('nama')->get(), 'kategoris' => Kategori::orderBy('nama')->get()]; }
    public function index(Request $r) {
        $q = Alat::with(['lab', 'kategori'])->orderBy('kode_inventaris');
        if ($r->filled('q')) $q->where(fn ($w) => $w->where('nama', 'like', "%{$r->q}%")->orWhere('kode_inventaris', 'like', "%{$r->q}%"));
        if ($r->filled('lab_id')) $q->where('lab_id', $r->lab_id);
        if ($r->filled('kategori_id')) $q->where('kategori_id', $r->kategori_id);
        if ($r->filled('status')) $q->where('status', $r->status);
        return view('alat.index', ['items' => $q->paginate(10)->withQueryString()] + $this->pilihan());
    }
    public function create() { return view('alat.form', ['item' => new Alat(['status' => 'Tersedia'])] + $this->pilihan()); }
    public function store(Request $r) {
        $d = $r->validate($this->rules() + ['jumlah' => 'nullable|integer|min:1|max:50'], Pesan::pesan(), Pesan::atribut());
        $jumlah = (int) ($d['jumlah'] ?? 1) ?: 1;
        unset($d['jumlah']);
        if ($jumlah > 1 && !empty($d['serial_number'])) {
            return back()->withInput()->withErrors(['serial_number' => 'Serial number berbeda untuk tiap unit. Kosongkan dulu, lalu isi lewat Edit.']);
        }
        $lab = Lab::findOrFail($d['lab_id']);
        $kategori = Kategori::findOrFail($d['kategori_id']);
        $kode = [];
        DB::transaction(function () use ($d, $jumlah, $lab, $kategori, &$kode) {
            for ($i = 0; $i < $jumlah; $i++) {
                $data = $d;
                $data['kode_inventaris'] = Alat::buatKode($lab, $kategori); // otomatis, tidak pernah diketik
                $kode[] = Alat::create($data)->kode_inventaris;
            }
        });
        $pesan = $jumlah > 1 ? "{$jumlah} unit berhasil ditambahkan ({$kode[0]} sampai {$kode[$jumlah - 1]})." : "Alat {$kode[0]} berhasil ditambahkan.";
        return redirect()->route('alat.index')->with('ok', $pesan);
    }
    public function edit(Alat $alat) { return view('alat.form', ['item' => $alat] + $this->pilihan()); }
    public function update(Request $r, Alat $alat) {
        $rules = $this->rules($alat->id);
        if ($alat->status === 'Dipinjam') unset($rules['status']); // status alat dipinjam diatur lewat Peminjaman
        $d = $r->validate($rules, Pesan::pesan(), Pesan::atribut());
        // Kalau lab atau kategori diganti, kode inventaris dibuat ulang mengikuti lab dan kategori baru
        if ((int) $d['lab_id'] !== (int) $alat->lab_id || (int) $d['kategori_id'] !== (int) $alat->kategori_id) {
            $d['kode_inventaris'] = Alat::buatKode(Lab::findOrFail($d['lab_id']), Kategori::findOrFail($d['kategori_id']));
        }
        $alat->update($d);
        return redirect()->route('alat.index')->with('ok', 'Alat berhasil diperbarui.');
    }
    public function destroy(Alat $alat) {
        if ($alat->status === 'Dipinjam') return back()->with('err', 'Alat sedang dipinjam, tidak bisa dihapus.');
        $alat->delete();
        return back()->with('ok', 'Alat berhasil dihapus beserta riwayatnya.');
    }
}
