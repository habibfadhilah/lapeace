<?php
namespace App\Http\Controllers;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
class ProfilController extends Controller {
    public function edit() { return view('profil.edit'); }
    public function updateNama(Request $r) {
        $d = $r->validate(['name' => 'required|max:100'], Pesan::pesan(), Pesan::atribut());
        $r->user()->update($d);
        return back()->with('ok', 'Nama berhasil diperbarui.');
    }
    public function update(Request $r) {
        $r->validate(['password_lama' => 'required', 'password' => 'required|min:6|confirmed'], Pesan::pesan(), Pesan::atribut());
        $user = $r->user();
        if (!Hash::check($r->password_lama, $user->password)) {
            return back()->withErrors(['password_lama' => 'Password lama salah.']);
        }
        // Password baru di-hash (bcrypt) sebelum disimpan, tidak pernah disimpan sebagai teks asli
        $user->update(['password' => Hash::make($r->password)]);
        return back()->with('ok', 'Password berhasil diubah.');
    }
}
