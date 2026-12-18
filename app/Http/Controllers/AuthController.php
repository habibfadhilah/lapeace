<?php
namespace App\Http\Controllers;
use App\Models\User;
use App\Support\Pesan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
class AuthController extends Controller {
    public function showLogin() { return view('auth.login'); }
    public function login(Request $r) {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required'], Pesan::pesan(), Pesan::atribut());
        // Auth::attempt membandingkan password yang diketik dengan hash di database (Hash::check)
        if (Auth::attempt($cred)) {
            $r->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }
        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }
    public function showDaftar() {
        abort_unless(config('lapeace.registrasi'), 404);
        return view('auth.daftar');
    }
    public function daftar(Request $r) {
        abort_unless(config('lapeace.registrasi'), 404);
        $d = $r->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|min:6|confirmed',
        ], Pesan::pesan(), Pesan::atribut());
        // Akun hasil pendaftaran selalu berperan User. Admin hanya dibuat lewat seeder.
        User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => Hash::make($d['password']), 'role' => 'user']);
        return redirect()->route('login')->with('ok', 'Akun berhasil dibuat. Silakan login.');
    }
    public function logout(Request $r) {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
