@extends('layouts.app')
@section('title', 'Lab')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="mb-0">Data Lab</h3><div class="text-muted small">Laboratorium di Jurusan Sistem Informasi. Kode lab menjadi awalan kode inventaris.</div></div>
  <a href="{{ route('lab.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Lab</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Kode</th><th>Nama</th><th>Jumlah Alat</th><th>Keterangan</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $i)
<tr><td><span class="badge bg-primary">{{ $i->kode }}</span></td><td class="fw-semibold">{{ $i->nama }}</td><td>{{ $i->alat_count }}</td><td>{{ $i->keterangan }}</td>
<td class="text-end text-nowrap"><a href="{{ route('lab.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
<form class="d-inline" method="POST" action="{{ route('lab.destroy', $i) }}" data-konfirmasi="Hapus lab {{ $i->nama }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="5" class="text-center text-muted py-4">Belum ada lab</td></tr>@endforelse
</tbody></table></div></div>
@endsection
