<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'LaPeace') - LaPeace</title>
<script>try{document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light')}catch(e){}</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<style>
.sidebar{position:fixed;top:0;left:0;bottom:0;width:250px;background:#0f172a;color:#cbd5e1;display:flex;flex-direction:column;z-index:1040;transition:transform .2s}
.sidebar .brand{font-family:ui-monospace,Consolas,monospace;font-size:1.25rem;color:#fff;letter-spacing:.5px}
.sidebar .nav-link{color:#cbd5e1;border-radius:.5rem;padding:.6rem .9rem}
.sidebar .nav-link:hover{background:#1e293b;color:#fff}
.sidebar .nav-link.active{background:#2563eb;color:#fff}
.sidebar .nav-link i{margin-right:.6rem}
.content{margin-left:250px;min-height:100vh}
.card{border-radius:.75rem;border-color:var(--bs-border-color-translucent)}
.table thead th{font-size:.75rem;text-transform:uppercase;letter-spacing:.04em;color:var(--bs-secondary-color);white-space:nowrap}
.stat-icon{width:46px;height:46px;border-radius:.75rem;display:flex;align-items:center;justify-content:center;font-size:1.4rem}
[data-bs-theme=dark] body{background:#0d1117}
[data-bs-theme=dark] .card{background:#161b22}
@media(max-width:991.98px){.sidebar{transform:translateX(-100%)}.sidebar.show{transform:none}.content{margin-left:0}}
</style>
</head>
<body class="bg-body-tertiary">
<aside class="sidebar" id="sidebar">
  <div class="px-4 py-4 border-bottom border-secondary-subtle">
    <div class="brand">&lt;/&gt; LaPeace</div>
    <div class="small text-secondary">Inventaris &amp; Peminjaman Lab</div>
  </div>
  <nav class="nav flex-column gap-1 p-3" style="overflow-y:auto">
    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i>Dashboard</a>
    <a class="nav-link {{ request()->routeIs('alat.*') ? 'active' : '' }}" href="{{ route('alat.index') }}"><i class="bi bi-pc-display"></i>Alat</a>
    <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" href="{{ route('peminjaman.index') }}"><i class="bi bi-arrow-left-right"></i>Peminjaman</a>
    <a class="nav-link {{ request()->routeIs('perawatan.*') ? 'active' : '' }}" href="{{ route('perawatan.index') }}"><i class="bi bi-tools"></i>Perawatan</a>
    @if(auth()->user()->isAdmin())
    <div class="small text-secondary text-uppercase px-3 pt-3 pb-1" style="letter-spacing:.06em">Data Master</div>
    <a class="nav-link {{ request()->routeIs('lab.*') ? 'active' : '' }}" href="{{ route('lab.index') }}"><i class="bi bi-building"></i>Lab</a>
    <a class="nav-link {{ request()->routeIs('kategori.*') ? 'active' : '' }}" href="{{ route('kategori.index') }}"><i class="bi bi-tags"></i>Kategori</a>
    @endif
  </nav>
  <div class="mt-auto p-3 border-top border-secondary-subtle">
    <div class="d-flex align-items-center gap-2 mb-3">
      <i class="bi bi-person-circle fs-3"></i>
      <div class="lh-sm"><div class="text-white">{{ auth()->user()->name }}</div>
      <span class="badge bg-{{ auth()->user()->isAdmin() ? 'danger' : 'info' }}">{{ ucfirst(auth()->user()->role) }}</span></div>
    </div>
    <div class="d-grid gap-2">
      <a href="{{ route('profil.edit') }}" class="btn btn-sm btn-outline-light"><i class="bi bi-person-gear me-1"></i>Profil</a>
      <button type="button" class="btn btn-sm btn-outline-light" onclick="var t=document.documentElement.getAttribute('data-bs-theme')==='dark'?'light':'dark';document.documentElement.setAttribute('data-bs-theme',t);try{localStorage.setItem('theme',t)}catch(e){}"><i class="bi bi-circle-half me-1"></i>Dark / Light</button>
      <form method="POST" action="{{ route('logout') }}" class="d-grid" data-konfirmasi="Yakin ingin keluar dari LaPeace?" data-tombol="Ya, keluar">@csrf<button class="btn btn-sm btn-danger"><i class="bi bi-box-arrow-right me-1"></i>Logout</button></form>
    </div>
  </div>
</aside>

<div class="content">
  <div class="d-lg-none d-flex align-items-center gap-3 p-3 bg-dark text-white">
    <button class="btn btn-outline-light btn-sm" type="button" onclick="document.getElementById('sidebar').classList.toggle('show')"><i class="bi bi-list"></i></button>
    <span class="font-monospace">&lt;/&gt; LaPeace</span>
  </div>
  <main class="p-3 p-lg-4">
    @if(session('ok'))<div class="alert alert-success alert-dismissible fade show"><i class="bi bi-check-circle me-1"></i>{{ session('ok') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if(session('err'))<div class="alert alert-danger alert-dismissible fade show"><i class="bi bi-exclamation-triangle me-1"></i>{{ session('err') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @if($errors->any())<div class="alert alert-danger alert-dismissible fade show"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>@endif
    @yield('content')
  </main>
</div>

<div class="modal fade" id="modalKonfirmasi" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered"><div class="modal-content">
    <div class="modal-header"><h5 class="modal-title">Konfirmasi</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
    <div class="modal-body" id="pesanKonfirmasi"></div>
    <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="button" class="btn btn-danger" id="btnYa">Ya, lanjutkan</button></div>
  </div></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Form dengan atribut data-konfirmasi menampilkan modal konfirmasi sebelum dikirim
var formTertunda = null;
document.addEventListener('submit', function (e) {
  var f = e.target;
  if (f.dataset && f.dataset.konfirmasi) {
    e.preventDefault();
    formTertunda = f;
    document.getElementById('pesanKonfirmasi').textContent = f.dataset.konfirmasi;
    document.getElementById('btnYa').textContent = f.dataset.tombol || 'Ya, lanjutkan';
    bootstrap.Modal.getOrCreateInstance(document.getElementById('modalKonfirmasi')).show();
  }
});
document.getElementById('btnYa').addEventListener('click', function () { if (formTertunda) formTertunda.submit(); });
// Tombol dengan data-modal-aksi membuka modal form (Tolak, Kembalikan)
document.querySelectorAll('[data-modal-aksi]').forEach(function (b) {
  b.addEventListener('click', function () {
    var m = document.getElementById(b.dataset.target);
    m.querySelector('form').action = b.dataset.modalAksi;
    m.querySelector('.nama-alat').textContent = b.dataset.nama;
    var tgl = m.querySelector('input[type=date]');
    if (tgl && b.dataset.min) tgl.min = b.dataset.min;
    bootstrap.Modal.getOrCreateInstance(m).show();
  });
});
</script>
@stack('scripts')
</body>
</html>
