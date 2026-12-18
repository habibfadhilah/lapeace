@extends('layouts.app')
@section('title', 'Kategori')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="mb-0">Kategori Alat</h3><div class="text-muted small">Awalan kategori menjadi bagian dari kode inventaris.</div></div>
  <a href="{{ route('kategori.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Awalan</th><th>Nama</th><th>Jumlah Alat</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $i)
<tr><td><span class="badge bg-primary">{{ $i->awalan }}</span></td><td class="fw-semibold">{{ $i->nama }}</td><td>{{ $i->alat_count }}</td>
<td class="text-end text-nowrap"><a href="{{ route('kategori.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
<form class="d-inline" method="POST" action="{{ route('kategori.destroy', $i) }}" data-konfirmasi="Hapus kategori {{ $i->nama }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form></td></tr>
@empty<tr><td colspan="4" class="text-center text-muted py-4">Belum ada kategori</td></tr>@endforelse
</tbody></table></div></div>
@endsection
