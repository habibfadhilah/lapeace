@extends('layouts.app')
@section('title', $perpanjang ? 'Ubah Rencana Kembali' : ($item->exists ? 'Edit Pengajuan' : 'Ajukan Peminjaman'))
@section('content')
<div class="mb-4"><h3 class="mb-0">{{ $perpanjang ? 'Ubah Rencana Tanggal Kembali' : ($item->exists ? 'Edit Pengajuan' : 'Ajukan Peminjaman') }}</h3></div>
<form method="POST" action="{{ $item->exists ? route('peminjaman.update', $item) : route('peminjaman.store') }}" class="card card-body">
  @csrf @if($item->exists) @method('PUT') @endif
  @if($perpanjang)
    <div class="mb-3"><div class="small text-muted">Alat</div><div class="fw-semibold">{{ $item->alat->kode_inventaris }} - {{ $item->alat->nama }} ({{ $item->alat->lab->nama }})</div></div>
    <div class="mb-3"><div class="small text-muted">Peminjam</div><div>{{ $item->user->name }} (mulai {{ $item->tanggal_pinjam }})</div></div>
    <div class="mb-3"><label class="form-label">Rencana Tanggal Kembali <span class="text-danger">*</span></label><input type="date" name="tanggal_kembali_rencana" class="form-control" min="{{ $item->tanggal_pinjam }}" value="{{ old('tanggal_kembali_rencana', $item->tanggal_kembali_rencana) }}" required></div>
  @else
    <div class="row">
      <div class="col-md-4 mb-3"><label class="form-label">Lab</label><select id="filterLab" class="form-select"><option value="">Semua lab</option>
        @foreach($labs as $l)<option value="{{ $l->id }}">{{ $l->nama }}</option>@endforeach</select></div>
      <div class="col-md-4 mb-3"><label class="form-label">Kategori</label><select id="filterKategori" class="form-select"><option value="">Semua kategori</option>
        @foreach($kategoris as $k)<option value="{{ $k->id }}">{{ $k->nama }}</option>@endforeach</select></div>
      <div class="col-md-4 mb-3"><label class="form-label">Alat <span class="text-danger">*</span></label><select name="alat_id" id="selAlat" class="form-select" required>
        <option value="">— Pilih alat —</option>
        @foreach($alat as $a)<option value="{{ $a->id }}" data-lab="{{ $a->lab_id }}" data-kategori="{{ $a->kategori_id }}" {{ old('alat_id', $item->alat_id) == $a->id ? 'selected' : '' }}>{{ $a->kode_inventaris }} - {{ $a->nama }} ({{ $a->lab->nama }}, {{ $a->kondisi }})</option>@endforeach</select>
        <div class="form-text">Hanya alat yang tersedia dan belum diajukan orang lain.</div></div>
    </div>
    <div class="row">
      <div class="col-md-6 mb-3"><label class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label><input type="date" name="tanggal_pinjam" class="form-control" @unless($item->exists) min="{{ date('Y-m-d') }}" @endunless value="{{ old('tanggal_pinjam', $item->tanggal_pinjam) }}" required></div>
      <div class="col-md-6 mb-3"><label class="form-label">Rencana Tanggal Kembali <span class="text-danger">*</span></label><input type="date" name="tanggal_kembali_rencana" class="form-control" min="{{ date('Y-m-d') }}" value="{{ old('tanggal_kembali_rencana', $item->tanggal_kembali_rencana) }}" required></div>
    </div>
    <div class="mb-3"><label class="form-label">Keperluan <span class="text-danger">*</span></label><textarea name="keperluan" rows="3" class="form-control" required>{{ old('keperluan', $item->keperluan) }}</textarea></div>
  @endif
  <div><button class="btn btn-primary"><i class="bi bi-save me-1"></i>Simpan</button> <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a></div>
</form>
@unless($perpanjang)
@push('scripts')
<script>
(function () {
  var fl = document.getElementById('filterLab'), fk = document.getElementById('filterKategori'), sa = document.getElementById('selAlat');
  function saring() {
    Array.prototype.forEach.call(sa.options, function (o) {
      if (!o.value) return;
      var cocok = (!fl.value || o.dataset.lab === fl.value) && (!fk.value || o.dataset.kategori === fk.value);
      o.hidden = !cocok; o.disabled = !cocok;
    });
    if (sa.selectedIndex > 0 && sa.options[sa.selectedIndex].disabled) sa.value = '';
  }
  fl.addEventListener('change', saring); fk.addEventListener('change', saring); saring();
})();
</script>
@endpush
@endunless
@endsection
