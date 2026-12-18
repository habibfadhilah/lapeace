@extends('layouts.app')
@section('title', 'Perawatan')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="mb-0">{{ $admin ? 'Perawatan & Laporan Kerusakan' : 'Laporan Saya' }}</h3><div class="text-muted small">Riwayat servis dan laporan kerusakan alat</div></div>
  <a href="{{ route('perawatan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>{{ $admin ? 'Tambah' : 'Buat Laporan' }}</a>
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Tanggal</th><th>Alat</th><th>Jenis</th><th>Deskripsi</th><th>Pelapor</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $i)
@php $boleh = $admin || ($i->user_id === auth()->id() && $i->status === 'Dilaporkan'); @endphp
<tr><td>{{ $i->tanggal }}</td><td>{{ $i->alat->nama }}<div class="small text-muted">{{ $i->alat->kode_inventaris }} &middot; {{ $i->alat->lab->nama }}</div></td><td>{{ $i->jenis }}</td><td>{{ \Illuminate\Support\Str::limit($i->deskripsi, 60) }}</td><td>{{ $i->user->name }}</td>
<td><span class="badge bg-{{ ['Dilaporkan'=>'secondary','Diproses'=>'warning','Selesai'=>'success'][$i->status] ?? 'secondary' }}">{{ $i->status }}</span></td>
<td class="text-end text-nowrap">@if($boleh)<a href="{{ route('perawatan.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
<form class="d-inline" method="POST" action="{{ route('perawatan.destroy', $i) }}" data-konfirmasi="Hapus data perawatan ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>@else<span class="text-muted small">-</span>@endif</td></tr>
@empty<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
