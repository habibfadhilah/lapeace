@extends('layouts.app')
@section('title', 'Profil')
@section('content')
<div class="mb-4"><h3 class="mb-0">Profil</h3><div class="text-muted small">{{ auth()->user()->email }} &middot; {{ ucfirst(auth()->user()->role) }}</div></div>
<div class="row g-3">
  <div class="col-lg-5"><form method="POST" action="{{ route('profil.nama') }}" class="card card-body h-100">
    @csrf @method('PUT')
    <h6 class="mb-3"><i class="bi bi-person me-1"></i>Ubah Nama</h6>
    <div class="mb-3"><label class="form-label">Nama <span class="text-danger">*</span></label><input name="name" class="form-control" maxlength="100" value="{{ old('name', auth()->user()->name) }}" required></div>
    <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Nama</button></div>
  </form></div>
  <div class="col-lg-7"><form method="POST" action="{{ route('profil.update') }}" class="card card-body h-100">
    @csrf @method('PUT')
    <h6 class="mb-3"><i class="bi bi-key me-1"></i>Ubah Password</h6>
    <div class="mb-3"><label class="form-label">Password Lama <span class="text-danger">*</span></label><input type="password" name="password_lama" class="form-control" required></div>
    <div class="mb-3"><label class="form-label">Password Baru <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" minlength="6" required><div class="form-text">Minimal 6 karakter.</div></div>
    <div class="mb-3"><label class="form-label">Konfirmasi Password Baru <span class="text-danger">*</span></label><input type="password" name="password_confirmation" class="form-control" required></div>
    <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan Password</button></div>
  </form></div>
</div>
@endsection
