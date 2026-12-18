<?php
namespace App\Http\Controllers;
use App\Models\Lab;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
class LabController extends Controller {
    private function validasi(Request $r, ?Lab $lab = null) {
        $r->merge(['kode' => strtoupper(trim((string) $r->input('kode')))]);
        $rules = [
            'nama' => ['required', 'max:100', Rule::unique('lab', 'nama')->ignore($lab ? $lab->id : null)],
            'keterangan' => 'nullable|max:255',
        ];
        // Kode lab dikunci setelah dipakai alat (supaya kode inventaris yang sudah ada tetap konsisten)
        if (!$lab || !$lab->alat()->exists()) {
            $rules['kode'] = ['required', 'regex:/^[A-Z]{2}$/', Rule::unique('lab', 'kode')->ignore($lab ? $lab->id : null)];
        }
        return $r->validate($rules, Pesan::pesan(), Pesan::atribut());
    }
    public function index() { return view('lab.index', ['items' => Lab::withCount('alat')->orderBy('nama')->get()]); }
    public function create() { return view('lab.form', ['item' => new Lab]); }
    public function store(Request $r) { Lab::create($this->validasi($r)); return redirect()->route('lab.index')->with('ok', 'Lab berhasil ditambahkan.'); }
    public function edit(Lab $lab) { return view('lab.form', ['item' => $lab]); }
    public function update(Request $r, Lab $lab) { $lab->update($this->validasi($r, $lab)); return redirect()->route('lab.index')->with('ok', 'Lab berhasil diperbarui.'); }
    public function destroy(Lab $lab) {
        if ($lab->alat()->exists()) return back()->with('err', 'Lab masih memiliki alat, tidak bisa dihapus.');
        $lab->delete();
        return back()->with('ok', 'Lab berhasil dihapus.');
    }
}
