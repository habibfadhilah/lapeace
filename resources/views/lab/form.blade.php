@extends('layouts.app')
@section('title', $item->exists ? 'Edit Lab' : 'Tambah Lab')
@section('content')
@php $terkunci = $item->exists && $item->alat()->exists(); @endphp
<div class="mb-4"><h3 class="mb-0">{{ $item->exists ? 'Edit' : 'Tambah' }} Lab</h3></div>
<form method="POST" action="{{ $item->exists ? route('lab.update', $item) : route('lab.store') }}" class="card card-body" style="max-width:640px">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="mb-3"><label class="form-label">Nama Lab <span class="text-danger">*</span></label><input name="nama" class="form-control" maxlength="100" value="{{ old('nama', $item->nama) }}" required></div>
  <div class="mb-3"><label class="form-label">Kode Lab (2 huruf) <span class="text-danger">*</span></label>
    @if($terkunci)
      <input class="form-control" value="{{ $item->kode }}" disabled><div class="form-text">Kode tidak dapat diubah karena sudah dipakai kode inventaris alat.</div>
    @else
      <input name="kode" class="form-control text-uppercase" maxlength="2" value="{{ old('kode', $item->kode) }}" required oninput="this.value=this.value.toUpperCase().replace(/[^A-Z]/g,'')">
      <div class="form-text">Contoh: TK. Kode alat nanti berbentuk TKKBD001 (kode lab + awalan kategori + nomor).</div>
    @endif
  </div>
  <div class="mb-3"><label class="form-label">Keterangan</label><input name="keterangan" class="form-control" maxlength="255" value="{{ old('keterangan', $item->keterangan) }}"></div>
  <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button> <a href="{{ route('lab.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@endsection
