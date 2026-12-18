@extends('layouts.app')
@section('title', $item->exists ? 'Edit Perawatan' : 'Tambah Perawatan')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="mb-4"><h3 class="mb-0">{{ $admin ? ($item->exists ? 'Edit' : 'Tambah') . ' Perawatan' : ($item->exists ? 'Edit Laporan' : 'Buat Laporan Kerusakan') }}</h3></div>
<form method="POST" action="{{ $item->exists ? route('perawatan.update', $item) : route('perawatan.store') }}" class="card card-body">
  @csrf @if($item->exists) @method('PUT') @endif
  <div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Alat <span class="text-danger">*</span></label><select name="alat_id" class="form-select" required>
      <option value="">— Pilih alat —</option>
      @foreach($alat as $a)<option value="{{ $a->id }}" {{ old('alat_id', $item->alat_id) == $a->id ? 'selected' : '' }}>{{ $a->kode_inventaris }} - {{ $a->nama }} ({{ $a->lab->nama }})</option>@endforeach</select></div>
    <div class="col-md-3 mb-3"><label class="form-label">Tanggal <span class="text-danger">*</span></label><input type="date" name="tanggal" class="form-control" value="{{ old('tanggal', $item->tanggal) }}" required></div>
    <div class="col-md-3 mb-3"><label class="form-label">Jenis @if($admin)<span class="text-danger">*</span>@endif</label>
      @if($admin)
        <select name="jenis" class="form-select" required>
        @foreach(\App\Models\Perawatan::JENIS as $j)<option {{ old('jenis', $item->jenis) == $j ? 'selected' : '' }}>{{ $j }}</option>@endforeach</select>
      @else
        <input class="form-control" value="Laporan Kerusakan" disabled>
      @endif
    </div>
  </div>
  @if($admin)
  <div class="row">
    <div class="col-md-6 mb-3"><label class="form-label">Status <span class="text-danger">*</span></label><select name="status" id="statusPerawatan" class="form-select" required>
      @foreach(\App\Models\Perawatan::STATUS as $s)<option {{ old('status', $item->status) == $s ? 'selected' : '' }}>{{ $s }}</option>@endforeach</select>
      <div class="form-text">Dilaporkan: alat belum diubah. Diproses atau Selesai: kondisi dan status alat diperbarui otomatis.</div></div>
    <div class="col-md-6 mb-3" id="boxKondisiAlat" style="display:none"><label class="form-label"><span id="labelKondisiAlat">Kondisi alat</span> <span class="text-danger">*</span></label>
      <select name="kondisi_alat" id="kondisiAlat" class="form-select">
        @foreach(\App\Models\Alat::KONDISI as $k)<option {{ old('kondisi_alat') == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select>
      <div class="form-text" id="infoKondisiAlat"></div></div>
  </div>
  @endif
  <div class="mb-3"><label class="form-label">Deskripsi <span class="text-danger">*</span></label><textarea name="deskripsi" rows="4" class="form-control" required>{{ old('deskripsi', $item->deskripsi) }}</textarea></div>
  <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button> <a href="{{ route('perawatan.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@if($admin)
@push('scripts')
<script>
(function () {
  var s = document.getElementById('statusPerawatan'), box = document.getElementById('boxKondisiAlat'),
      k = document.getElementById('kondisiAlat'), label = document.getElementById('labelKondisiAlat'), info = document.getElementById('infoKondisiAlat');
  var sudahDiisi = {{ old('kondisi_alat') ? 'true' : 'false' }};
  function atur(ubahDefault) {
    if (s.value === 'Diproses') {
      box.style.display = ''; label.textContent = 'Kondisi alat saat diperiksa';
      info.textContent = 'Alat otomatis berstatus Perawatan.';
      if (ubahDefault) k.value = 'Rusak Ringan';
    } else if (s.value === 'Selesai') {
      box.style.display = ''; label.textContent = 'Kondisi alat setelah perawatan';
      info.textContent = 'Baik atau Rusak Ringan: alat Tersedia. Rusak Berat: alat Nonaktif.';
      if (ubahDefault) k.value = 'Baik';
    } else { box.style.display = 'none'; }
  }
  s.addEventListener('change', function () { atur(true); });
  atur(!sudahDiisi);
})();
</script>
@endpush
@endif
@endsection
