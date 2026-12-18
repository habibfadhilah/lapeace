@extends('layouts.app')
@section('title', $item->exists ? 'Edit Kategori' : 'Tambah Kategori')
@section('content')
@php $terkunci = $item->exists && $item->alat()->exists(); @endphp
<div class="mb-4"><h3 class="mb-0">{{ $item->exists ? 'Edit' : 'Tambah' }} Kategori</h3></div>
<form method="POST" action="{{ $item->exists ? route('kategori.update', $item) : route('kategori.store') }}" class="card card-body" style="max-width:640px">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="mb-3"><label class="form-label">Nama Kategori <span class="text-danger">*</span></label><input name="nama" class="form-control" maxlength="50" value="{{ old('nama', $item->nama) }}" required></div>
  <div class="mb-3"><label class="form-label">Awalan Kode (2 sampai 4 huruf) <span class="text-danger">*</span></label>
    @if($terkunci)
      <input class="form-control" value="{{ $item->awalan }}" disabled><div class="form-text">Awalan tidak dapat diubah karena sudah dipakai kode inventaris alat.</div>
    @else
      <input name="awalan" class="form-control text-uppercase" maxlength="4" value="{{ old('awalan', $item->awalan) }}" required oninput="this.value=this.value.toUpperCase().replace(/[^A-Z]/g,'')">
      <div class="form-text">Contoh: KBD untuk Keyboard.</div>
    @endif
  </div>
  <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button> <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@endsection
