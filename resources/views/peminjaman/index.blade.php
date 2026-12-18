@extends('layouts.app')
@section('title', 'Peminjaman')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="d-flex justify-content-between align-items-center mb-4">
  <div><h3 class="mb-0">{{ $admin ? 'Data Peminjaman' : 'Peminjaman Saya' }}</h3><div class="text-muted small">{{ $admin ? 'Proses pengajuan, perpanjangan, dan pengembalian alat' : 'Ajukan dan pantau peminjaman alat lab' }}</div></div>
  @if($admin)
    <form method="POST" action="{{ route('peminjaman.bersihkan') }}" data-konfirmasi="Hapus semua riwayat berstatus Dikembalikan, Ditolak, dan Dibatalkan? Data yang sudah dihapus tidak bisa dikembalikan.">@csrf @method('DELETE')<button class="btn btn-outline-danger"><i class="bi bi-eraser me-1"></i>Bersihkan Riwayat</button></form>
  @else
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>Ajukan Peminjaman</a>
  @endif
</div>
<div class="card"><div class="table-responsive"><table class="table table-hover mb-0 align-middle">
<thead><tr><th>Alat</th><th>Peminjam</th><th>Pinjam</th><th>Rencana Kembali</th><th>Dikembalikan</th><th>Keperluan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead><tbody>
@forelse($items as $i)
@php
  $milik = $i->user_id === auth()->id();
  $ubahUser = !$admin && $milik && $i->status === 'Diajukan';
  $hapusAdmin = $admin && in_array($i->status, ['Dikembalikan', 'Ditolak', 'Dibatalkan']);
  $userPerpanjang = !$admin && $milik && $i->status === 'Disetujui' && $i->status_perpanjangan !== 'Menunggu';
  $badge = ['Diajukan'=>'secondary','Disetujui'=>'primary','Ditolak'=>'danger','Dikembalikan'=>'success','Hilang'=>'dark','Dibatalkan'=>'light text-dark border'][$i->status] ?? 'secondary';
@endphp
<tr>
<td>{{ $i->alat->nama }}<div class="small text-muted">{{ $i->alat->kode_inventaris }} &middot; {{ $i->alat->lab->nama }}</div></td>
<td>{{ $i->user->name }}</td>
<td>{{ $i->tanggal_pinjam }}</td>
<td>{{ $i->tanggal_kembali_rencana }}
  @if($i->status_perpanjangan === 'Menunggu')<div class="small text-warning-emphasis"><i class="bi bi-hourglass-split"></i> Minta perpanjang s/d {{ $i->tanggal_perpanjangan }}<br>Alasan: {{ $i->alasan_perpanjangan }}</div>
  @elseif($i->status_perpanjangan === 'Disetujui')<div class="small text-success">Perpanjangan disetujui</div>
  @elseif($i->status_perpanjangan === 'Ditolak')<div class="small text-danger">Perpanjangan ditolak: {{ $i->catatan_perpanjangan }}</div>@endif
</td>
<td>@if($i->tanggal_kembali){{ $i->tanggal_kembali }}@if($i->kondisi_kembali)<div class="small text-muted">Kondisi: {{ $i->kondisi_kembali }}</div>@endif @elseif(in_array($i->status, ['Diajukan','Disetujui']))<span class="text-muted">Belum dikembalikan</span>@else - @endif</td>
<td>{{ \Illuminate\Support\Str::limit($i->keperluan, 50) }}@if($i->catatan_admin)<div class="small text-danger">Catatan: {{ $i->catatan_admin }}</div>@endif</td>
<td><span class="badge bg-{{ $badge }}">{{ $i->status }}</span></td>
<td class="text-end text-nowrap">
  @if($admin && $i->status === 'Diajukan')
    <form class="d-inline" method="POST" action="{{ route('peminjaman.setujui', $i) }}" data-konfirmasi="Setujui peminjaman {{ $i->alat->nama }} oleh {{ $i->user->name }}?">@csrf @method('PATCH')<button class="btn btn-sm btn-success"><i class="bi bi-check-lg me-1"></i>Setujui</button></form>
    <button type="button" class="btn btn-sm btn-outline-danger" data-target="modalTolak" data-modal-aksi="{{ route('peminjaman.tolak', $i) }}" data-nama="{{ $i->alat->nama }}"><i class="bi bi-x-lg me-1"></i>Tolak</button>
  @endif
  @if($admin && $i->status === 'Disetujui')
    @if($i->status_perpanjangan === 'Menunggu')
      <form class="d-inline" method="POST" action="{{ route('peminjaman.perpanjangan.setujui', $i) }}" data-konfirmasi="Setujui perpanjangan sampai {{ $i->tanggal_perpanjangan }}?">@csrf @method('PATCH')<button class="btn btn-sm btn-success" title="Setujui perpanjangan"><i class="bi bi-calendar-check me-1"></i>Perpanjangan</button></form>
      <button type="button" class="btn btn-sm btn-outline-danger" data-target="modalTolakPerpanjangan" data-modal-aksi="{{ route('peminjaman.perpanjangan.tolak', $i) }}" data-nama="{{ $i->alat->nama }}" title="Tolak perpanjangan"><i class="bi bi-calendar-x"></i></button>
    @endif
    <button type="button" class="btn btn-sm btn-info" data-target="modalKembali" data-modal-aksi="{{ route('peminjaman.kembalikan', $i) }}" data-nama="{{ $i->alat->nama }}"><i class="bi bi-box-arrow-in-down me-1"></i>Kembalikan</button>
    <a href="{{ route('peminjaman.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Ubah rencana tanggal kembali langsung"><i class="bi bi-calendar-plus"></i></a>
  @endif
  @if($hapusAdmin)<form class="d-inline" method="POST" action="{{ route('peminjaman.destroy', $i) }}" data-konfirmasi="Hapus data peminjaman ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Hapus"><i class="bi bi-trash"></i></button></form>@endif
  @if($ubahUser)
    <a href="{{ route('peminjaman.edit', $i) }}" class="btn btn-sm btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
    <form class="d-inline" method="POST" action="{{ route('peminjaman.batalkan', $i) }}" data-konfirmasi="Batalkan pengajuan peminjaman {{ $i->alat->nama }}?" data-tombol="Ya, batalkan">@csrf @method('PATCH')<button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-circle me-1"></i>Batalkan</button></form>
  @endif
  @if($userPerpanjang)
    <button type="button" class="btn btn-sm btn-outline-primary" data-target="modalPerpanjang" data-modal-aksi="{{ route('peminjaman.perpanjangan', $i) }}" data-nama="{{ $i->alat->nama }}" data-min="{{ \Carbon\Carbon::parse($i->tanggal_kembali_rencana)->addDay()->toDateString() }}"><i class="bi bi-calendar-plus me-1"></i>Perpanjang</button>
  @endif
</td></tr>
@empty<tr><td colspan="8" class="text-center text-muted py-4">Belum ada data peminjaman</td></tr>@endforelse
</tbody></table></div></div>
<div class="mt-3">{{ $items->links() }}</div>

@if($admin)
<div class="modal fade" id="modalTolak" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content">
  @csrf @method('PATCH')
  <div class="modal-header"><h5 class="modal-title">Tolak Pengajuan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><p>Alat: <strong class="nama-alat"></strong></p>
    <label class="form-label">Alasan penolakan <span class="text-danger">*</span></label><textarea name="catatan_admin" rows="3" class="form-control" maxlength="255" required></textarea></div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Tolak</button></div>
</form></div></div>

<div class="modal fade" id="modalTolakPerpanjangan" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content">
  @csrf @method('PATCH')
  <div class="modal-header"><h5 class="modal-title">Tolak Perpanjangan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><p>Alat: <strong class="nama-alat"></strong></p>
    <label class="form-label">Alasan penolakan <span class="text-danger">*</span></label><textarea name="catatan_perpanjangan" rows="3" class="form-control" maxlength="255" required></textarea></div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-danger">Tolak Perpanjangan</button></div>
</form></div></div>

<div class="modal fade" id="modalKembali" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content">
  @csrf @method('PATCH')
  <div class="modal-header"><h5 class="modal-title">Proses Pengembalian</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><p>Alat: <strong class="nama-alat"></strong></p>
    <label class="form-label">Kondisi alat saat dikembalikan <span class="text-danger">*</span></label>
    <select name="kondisi_kembali" class="form-select mb-3" required>
      <option value="">— Pilih kondisi —</option>
      @foreach(\App\Models\Peminjaman::KONDISI_KEMBALI as $k)<option value="{{ $k }}">{{ $k === 'Hilang' ? 'Hilang (tidak dikembalikan)' : $k }}</option>@endforeach
    </select>
    <label class="form-label">Catatan (opsional)</label><textarea name="catatan" rows="2" class="form-control" maxlength="255"></textarea>
    <div class="form-text mt-2">Baik: alat Tersedia. Rusak: alat masuk Perawatan dan laporan perawatan dibuat otomatis. Hilang: alat berstatus Hilang.</div></div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Simpan Pengembalian</button></div>
</form></div></div>
@else
<div class="modal fade" id="modalPerpanjang" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form method="POST" class="modal-content">
  @csrf @method('PATCH')
  <div class="modal-header"><h5 class="modal-title">Ajukan Perpanjangan</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body"><p>Alat: <strong class="nama-alat"></strong></p>
    <label class="form-label">Tanggal kembali yang baru <span class="text-danger">*</span></label><input type="date" name="tanggal_perpanjangan" class="form-control mb-3" required>
    <label class="form-label">Alasan <span class="text-danger">*</span></label><textarea name="alasan_perpanjangan" rows="3" class="form-control" maxlength="255" required></textarea></div>
  <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary">Kirim ke Admin</button></div>
</form></div></div>
@endif
@endsection
