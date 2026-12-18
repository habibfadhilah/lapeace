<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Daftar - LaPeace</title>
<script>try{document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light')}catch(e){}</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex align-items-center" style="min-height:100vh">
<div class="container py-4" style="max-width:440px">
  <div class="card shadow border-0" style="border-radius:1rem">
    <div class="card-body p-4">
      <h3 class="mb-0 font-monospace">&lt;/&gt; LaPeace</h3>
      <p class="text-muted small mb-4">Buat akun baru (peran: User)</p>
      @if($errors->any())<div class="alert alert-danger py-2"><ul class="mb-0 ps-3">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif
      <form method="POST" action="{{ route('daftar') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Nama <span class="text-danger">*</span></label><input name="name" value="{{ old('name') }}" class="form-control" maxlength="100" required autofocus></div>
        <div class="mb-3"><label class="form-label">Email <span class="text-danger">*</span></label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
        <div class="mb-3"><label class="form-label">Password <span class="text-danger">*</span></label><input type="password" name="password" class="form-control" minlength="6" required><div class="form-text">Minimal 6 karakter.</div></div>
        <div class="mb-3"><label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label><input type="password" name="password_confirmation" class="form-control" required></div>
        <button class="btn btn-primary w-100"><i class="bi bi-person-plus me-1"></i>Daftar</button>
      </form>
      <div class="text-center small mt-3">Sudah punya akun? <a href="{{ route('login') }}">Login</a></div>
    </div>
  </div>
</div>
</body>
</html>
