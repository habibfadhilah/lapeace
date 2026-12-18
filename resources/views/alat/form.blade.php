@extends('layouts.app')
@section('title', $item->exists ? 'Edit Alat' : 'Tambah Alat')
@section('content')
<div class="mb-4"><h3 class="mb-0">{{ $item->exists ? 'Edit' : 'Tambah' }} Alat</h3></div>
<form method="POST" action="{{ $item->exists ? route('alat.update', $item) : route('alat.store') }}" class="card card-body">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="row">
    <div class="col-md-4 mb-3"><label class="form-label">Lab <span class="text-danger">*</span></label>
      <select name="lab_id" id="selLab" class="form-select" required>
        <option value="">— Pilih lab —</option>
        @foreach($labs as $l)<option value="{{ $l->id }}" data-kode="{{ $l->kode }}" {{ old('lab_id', $item->lab_id) == $l->id ? 'selected' : '' }}>{{ $l->nama }} ({{ $l->kode }})</option>@endforeach</select>
      @if($labs->isEmpty())<div class="form-text text-danger">Belum ada lab. <a href="{{ route('lab.create') }}">Tambah lab</a> dulu.</div>@endif</div>
    <div class="col-md-4 mb-3"><label class="form-label">Kategori <span class="text-danger">*</span></label>
      <select name="kategori_id" id="selKategori" class="form-select" required>
        <option value="">— Pilih kategori —</option>
        @foreach($kategoris as $k)<option value="{{ $k->id }}" data-awalan="{{ $k->awalan }}" {{ old('kategori_id', $item->kategori_id) == $k->id ? 'selected' : '' }}>{{ $k->nama }} ({{ $k->awalan }})</option>@endforeach</select>
      <div class="form-text">Kategori baru? <a href="{{ route('kategori.create') }}">Tambah kategori</a>.</div></div>
    <div class="col-md-4 mb-3"><label class="form-label">Kode Inventaris</label>
      @if($item->exists)
        <input class="form-control" value="{{ $item->kode_inventaris }}" disabled><div class="form-text">Kode berubah otomatis kalau lab atau kategori diganti.</div>
      @else
        <input class="form-control" id="infoKode" value="Otomatis" disabled><div class="form-text">Dibuat sistem: kode lab + awalan kategori + nomor.</div>
      @endif
    </div>
    <div class="col-md-8 mb-3"><label class="form-label">Nama Alat <span class="text-danger">*</span></label><input name="nama" class="form-control" value="{{ old('nama', $item->nama) }}" required></div>
    <div class="col-md-4 mb-3"><label class="form-label">Merek</label><input name="merek" class="form-control" value="{{ old('merek', $item->merek) }}"></div>
    <div class="col-md-4 mb-3"><label class="form-label">Serial Number</label><input name="serial_number" class="form-control" value="{{ old('serial_number', $item->serial_number) }}"><div class="form-text">Nomor seri dari pabrik (opsional, harus unik per unit).</div></div>
    <div class="col-md-4 mb-3"><label class="form-label">Kondisi <span class="text-danger">*</span></label><select name="kondisi" class="form-select" required>
      <option value="">— Pilih kondisi —</option>
      @foreach(\App\Models\Alat::KONDISI as $k)<option {{ old('kondisi', $item->kondisi) == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select></div>
    <div class="col-md-4 mb-3"><label class="form-label">Status <span class="text-danger">*</span></label>
      @if($item->status === 'Dipinjam')
        <input class="form-control" value="Dipinjam" disabled><div class="form-text">Diatur otomatis lewat modul Peminjaman.</div>
      @else
        <select name="status" class="form-select" required>
        @foreach(\App\Models\Alat::STATUS_FORM as $k)<option {{ old('status', $item->status) == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select>
      @endif
    </div>
    @unless($item->exists)
    <div class="col-md-4 mb-3"><label class="form-label">Jumlah Unit</label><input type="number" name="jumlah" class="form-control" min="1" max="50" value="{{ old('jumlah', 1) }}"><div class="form-text">Lebih dari 1 untuk menambah beberapa unit sekaligus (serial number dikosongkan).</div></div>
    @endunless
    <div class="col-md-4 mb-3"><label class="form-label">Tahun Pengadaan</label><input type="number" name="tahun_pengadaan" class="form-control" value="{{ old('tahun_pengadaan', $item->tahun_pengadaan) }}"></div>
  </div>
  <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" rows="3" class="form-control">{{ old('keterangan', $item->keterangan) }}</textarea></div>
  <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button> <a href="{{ route('alat.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@unless($item->exists)
@push('scripts')
<script>
(function () {
  var lab = document.getElementById('selLab'), kat = document.getElementById('selKategori'), info = document.getElementById('infoKode');
  function ubah() {
    var l = lab.options[lab.selectedIndex], k = kat.options[kat.selectedIndex];
    var kl = l && l.dataset.kode ? l.dataset.kode : '', ka = k && k.dataset.awalan ? k.dataset.awalan : '';
    info.value = (kl && ka) ? 'Otomatis (' + kl + ka + '001, ...)' : 'Otomatis';
  }
  lab.addEventListener('change', ubah); kat.addEventListener('change', ubah); ubah();
})();
</script>
@endpush
@endunless
@endsection
