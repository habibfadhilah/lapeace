@extends('layouts.app')
@section('title', 'Alat')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="mb-0">Data Alat Lab</h3><div class="text-muted small">Inventaris alat laboratorium Jurusan Sistem Informasi</div></div>
  @if($admin)<a href="{{ route('alat.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Alat</a>@endif
</div>
<form class="row g-2 mb-3" method="GET">
  <div class="col-md-3"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama / kode inventaris"></div>
  <div class="col-md-2"><select name="lab_id" class="form-select"><option value="">Semua lab</option>
    @foreach($labs as $l)<option value="{{ $l->id }}" {{ request('lab_id') == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="kategori_id" class="form-select"><option value="">Semua kategori</option>
    @foreach($kategoris as $k)<option value="{{ $k->id }}" {{ request('kategori_id') == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach</select></div>
  <div class="col-md-2"><select name="status" class="form-select"><option value="">Semua status</option>
    @foreach(\App\Models\Alat::STATUS as $k)<option {{ request('status') == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach</select></div>
  <div class="col-md-3"><button class="btn btn-outline-primary"><i class="bi bi-funnel me-1"></i>Filter</button> <a href="{{ route('alat.index') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Kode</th><th>Nama</th><th>Lab</th><th>Kategori</th><th>Kondisi</th><th>Status</th><th>Tahun</th>@if($admin)<th class="text-end">Aksi</th>@endif</tr></thead><tbody>
@forelse($items as $i)
<tr><td class="fw-semibold">{{ $i->kode_inventaris }}</td><td>{{ $i->nama }}<div class="small text-muted">{{ $i->merek }}@if($i->serial_number) &middot; SN: {{ $i->serial_number }}@endif</div></td>
<td><span class="badge bg-primary-subtle text-primary-emphasis">{{ $i->lab->nama }}</span></td><td>{{ $i->kategori->nama }}</td>
<td><span class="badge bg-{{ ['Baik'=>'success','Rusak Ringan'=>'warning','Rusak Berat'=>'danger'][$i->kondisi] ?? 'secondary' }}">{{ $i->kondisi }}</span></td>
<td><span class="badge bg-{{ ['Tersedia'=>'success','Dipinjam'=>'primary','Perawatan'=>'warning','Nonaktif'=>'secondary','Hilang'=>'dark'][$i->status] ?? 'secondary' }}">{{ $i->status }}</span></td><td>{{ $i->tahun_pengadaan }}</td>
@if($admin)<td class="text-end text-nowrap"><a href="{{ route('alat.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
@if($i->status !== 'Dipinjam')<form class="d-inline" method="POST" action="{{ route('alat.destroy', $i) }}" data-konfirmasi="Hapus alat {{ $i->kode_inventaris }} beserta seluruh riwayat peminjaman dan perawatannya?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>@endif</td>@endif</tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data alat</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
