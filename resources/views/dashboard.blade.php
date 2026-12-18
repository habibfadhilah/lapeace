@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
@php $admin = auth()->user()->isAdmin(); @endphp
<div class="mb-4"><h3 class="mb-0">Dashboard</h3><div class="text-muted small">Ringkasan inventaris dan aktivitas lab Jurusan Sistem Informasi</div></div>

<form method="GET" action="{{ route('dashboard') }}" class="card card-body mb-4">
  <div class="row g-3 align-items-end">
    <div class="col-md-3"><label class="form-label small text-muted mb-1">Lab</label>
      <select name="lab" class="form-select"><option value="">Semua lab</option>
        @foreach($labs as $l)<option value="{{ $l->id }}" {{ $labDipilih == $l->id ? 'selected' : '' }}>{{ $l->nama }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label small text-muted mb-1">Kategori Alat</label>
      <select name="kategori" class="form-select"><option value="">Semua kategori</option>
        @foreach($kategoris as $k)<option value="{{ $k->id }}" {{ $katDipilih == $k->id ? 'selected' : '' }}>{{ $k->nama }}</option>@endforeach</select></div>
    <div class="col-md-3"><label class="form-label small text-muted mb-1">Periode Aktivitas</label>
      <select name="periode" class="form-select">@foreach([3,6,12] as $p)<option value="{{ $p }}" {{ $periode === $p ? 'selected' : '' }}>{{ $p }} bulan terakhir</option>@endforeach</select></div>
    <div class="col-md-3 d-flex gap-2 justify-content-md-end">
      <button class="btn btn-primary"><i class="bi bi-funnel me-1"></i>Terapkan</button>
      <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">Reset</a></div>
  </div>
  <div class="form-text mt-2">Lab dan kategori memengaruhi kartu dan semua diagram. Periode memengaruhi diagram aktivitas bulanan.</div>
</form>

<div class="row g-3 mb-4">
  @foreach([
    ['Total Alat',$totalAlat,'primary','bi-pc-display'],
    ['Alat Tersedia',$tersedia,'success','bi-check-circle'],
    ['Sedang Dipinjam',$dipinjam,'info','bi-arrow-left-right'],
    ['Alat dalam Perawatan',$perawatanAlat,'secondary','bi-tools'],
    [$admin ? 'Pengajuan Menunggu' : 'Pengajuan Saya (Menunggu)',$menunggu,'warning','bi-hourglass-split'],
    [$admin ? 'Laporan Belum Selesai' : 'Laporan Saya (Belum Selesai)',$laporanAktif,'danger','bi-exclamation-triangle'],
  ] as [$l,$v,$c,$ic])
  <div class="col-6 col-xl-4"><div class="card h-100"><div class="card-body d-flex align-items-center gap-3">
    <div class="stat-icon bg-{{ $c }}-subtle text-{{ $c }}-emphasis"><i class="bi {{ $ic }}"></i></div>
    <div><div class="text-muted small">{{ $l }}</div><div class="fs-3 fw-bold lh-1">{{ $v }}</div></div>
  </div></div></div>
  @endforeach
</div>

<div class="row g-3 mb-4">
  <div class="col-lg-7"><div class="card h-100"><div class="card-body">
    <h6 class="mb-0">Aktivitas Bulanan</h6><div class="text-muted small mb-3">Peminjaman vs perawatan{{ $admin ? '' : ' (milik saya)' }}</div>
    @if($adaAktivitas)<div style="position:relative;height:280px"><canvas id="chartAktivitas"></canvas></div>@else<div class="text-muted text-center py-5">Belum ada data</div>@endif
  </div></div></div>
  <div class="col-lg-5"><div class="card h-100"><div class="card-body">
    <h6 class="mb-0">Status Alat</h6><div class="text-muted small mb-3">Distribusi status alat</div>
    @if($adaAlat)<div style="position:relative;height:280px"><canvas id="chartStatus"></canvas></div>@else<div class="text-muted text-center py-5">Belum ada data</div>@endif
  </div></div></div>
  <div class="col-lg-5"><div class="card h-100"><div class="card-body">
    <h6 class="mb-0">Alat per Lab</h6><div class="text-muted small mb-3">Jumlah unit di setiap lab</div>
    @if($adaAlat)<div style="position:relative;height:280px"><canvas id="chartLab"></canvas></div>@else<div class="text-muted text-center py-5">Belum ada data</div>@endif
  </div></div></div>
  <div class="col-lg-7"><div class="card h-100"><div class="card-body">
    <h6 class="mb-0">Kondisi Alat per Kategori</h6><div class="text-muted small mb-3">Baik, Rusak Ringan, dan Rusak Berat</div>
    @if($adaAlat)<div style="position:relative;height:280px"><canvas id="chartKondisi"></canvas></div>@else<div class="text-muted text-center py-5">Belum ada data</div>@endif
  </div></div></div>
</div>

<div class="row g-3">
  <div class="col-lg-6"><div class="card h-100"><div class="card-header bg-transparent fw-semibold">Peminjaman Terbaru</div><div class="table-responsive">
    <table class="table table-hover mb-0 align-middle"><thead><tr><th>Tgl Pinjam</th><th>Alat</th><th>Peminjam</th><th>Status</th></tr></thead><tbody>
    @forelse($peminjamanBaru as $p)<tr><td>{{ $p->tanggal_pinjam }}</td><td>{{ $p->alat->nama }}</td><td>{{ $p->user->name }}</td><td>{{ $p->status }}</td></tr>@empty<tr><td colspan="4" class="text-muted text-center py-3">Belum ada data</td></tr>@endforelse
    </tbody></table></div></div></div>
  <div class="col-lg-6"><div class="card h-100"><div class="card-header bg-transparent fw-semibold">Perawatan Terbaru</div><div class="table-responsive">
    <table class="table table-hover mb-0 align-middle"><thead><tr><th>Tanggal</th><th>Alat</th><th>Jenis</th><th>Status</th></tr></thead><tbody>
    @forelse($perawatanBaru as $p)<tr><td>{{ $p->tanggal }}</td><td>{{ $p->alat->nama }}</td><td>{{ $p->jenis }}</td><td>{{ $p->status }}</td></tr>@empty<tr><td colspan="4" class="text-muted text-center py-3">Belum ada data</td></tr>@endforelse
    </tbody></table></div></div></div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.js"></script>
<script>
var D = @json($chart);
var charts = [];
function terapkanTema() {
  var gelap = document.documentElement.getAttribute('data-bs-theme') === 'dark';
  Chart.defaults.color = gelap ? '#c9d1d9' : '#495057';
  Chart.defaults.borderColor = gelap ? 'rgba(255,255,255,.08)' : 'rgba(0,0,0,.08)';
}
function buat(id, config) {
  var el = document.getElementById(id);
  if (!el) return;
  config.options = Object.assign({ responsive: true, maintainAspectRatio: false }, config.options || {});
  charts.push(new Chart(el, config));
}
function gambar() {
  charts.forEach(function (c) { c.destroy(); });
  charts = [];
  terapkanTema();
  var sumbuY = { y: { beginAtZero: true, ticks: { precision: 0 } } };
  buat('chartAktivitas', { type: 'line', data: { labels: D.aktivitas.labels, datasets: [
    { label: 'Peminjaman', data: D.aktivitas.peminjaman, borderColor: '#3b82f6', backgroundColor: '#3b82f6', tension: .3 },
    { label: 'Perawatan', data: D.aktivitas.perawatan, borderColor: '#f59e0b', backgroundColor: '#f59e0b', tension: .3 } ] },
    options: { scales: sumbuY } });
  buat('chartStatus', { type: 'doughnut', data: { labels: D.status.labels, datasets: [{ data: D.status.data,
    backgroundColor: ['#22c55e', '#3b82f6', '#f59e0b', '#94a3b8', '#ef4444'], borderWidth: 0 }] },
    options: { plugins: { legend: { position: 'bottom' } } } });
  buat('chartLab', { type: 'bar', data: { labels: D.lab.labels, datasets: [{ label: 'Jumlah alat', data: D.lab.data, backgroundColor: '#3b82f6', borderRadius: 6 }] },
    options: { plugins: { legend: { display: false } }, scales: sumbuY } });
  buat('chartKondisi', { type: 'bar', data: { labels: D.kondisi.labels, datasets: [
    { label: 'Baik', data: D.kondisi.baik, backgroundColor: '#22c55e', borderRadius: 4 },
    { label: 'Rusak Ringan', data: D.kondisi.ringan, backgroundColor: '#f59e0b', borderRadius: 4 },
    { label: 'Rusak Berat', data: D.kondisi.berat, backgroundColor: '#ef4444', borderRadius: 4 } ] },
    options: { scales: sumbuY } });
}
gambar();
// Gambar ulang saat tombol Dark/Light ditekan
new MutationObserver(gambar).observe(document.documentElement, { attributes: true, attributeFilter: ['data-bs-theme'] });
</script>
@endpush
@endsection
