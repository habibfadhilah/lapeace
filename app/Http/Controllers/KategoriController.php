<?php
namespace App\Http\Controllers;
use App\Models\Kategori;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class KategoriController extends Controller {
    private function validasi(Request $r, ?Kategori $kategori = null) {
        $r->merge(['awalan' => strtoupper(trim((string) $r->input('awalan')))]);
        $rules = ['nama' => ['required', 'max:50', Rule::unique('kategori', 'nama')->ignore($kategori ? $kategori->id : null)]];
        // Awalan dikunci setelah dipakai alat (supaya kode inventaris yang sudah ada tetap konsisten)
        if (!$kategori || !$kategori->alat()->exists()) {
            $rules['awalan'] = ['required', 'regex:/^[A-Z]{2,4}$/', Rule::unique('kategori', 'awalan')->ignore($kategori ? $kategori->id : null)];
        }
        return $r->validate($rules, Pesan::pesan(), Pesan::atribut());
    }
    public function index() { return view('kategori.index', ['items' => Kategori::withCount('alat')->orderBy('nama')->get()]); }
    public function create() { return view('kategori.form', ['item' => new Kategori]); }
    public function store(Request $r) { Kategori::create($this->validasi($r)); return redirect()->route('kategori.index')->with('ok', 'Kategori berhasil ditambahkan.'); }
    public function edit(Kategori $kategori) { return view('kategori.form', ['item' => $kategori]); }
    public function update(Request $r, Kategori $kategori) { $kategori->update($this->validasi($r, $kategori)); return redirect()->route('kategori.index')->with('ok', 'Kategori berhasil diperbarui.'); }
    public function destroy(Kategori $kategori) {
        if ($kategori->alat()->exists()) return back()->with('err', 'Kategori masih dipakai alat, tidak bisa dihapus.');
        $kategori->delete();
        return back()->with('ok', 'Kategori berhasil dihapus.');
    }
}
