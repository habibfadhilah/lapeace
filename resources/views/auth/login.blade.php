<!doctype html>
<html lang="id" data-bs-theme="light">
<head>
<meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Login - LaPeace</title>
<script>try{document.documentElement.setAttribute('data-bs-theme', localStorage.getItem('theme') || 'light')}catch(e){}</script>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
</head>
<body class="bg-body-tertiary d-flex align-items-center" style="min-height:100vh">
<div class="container" style="max-width:420px">
  <div class="card shadow border-0" style="border-radius:1rem">
    <div class="card-body p-4">
      <h3 class="mb-0 font-monospace">&lt;/&gt; LaPeace</h3>
      <p class="text-muted small mb-4">Sistem Informasi Inventaris dan Peminjaman Alat Lab Jurusan Sistem Informasi</p>
      @if(session('ok'))<div class="alert alert-success py-2">{{ session('ok') }}</div>@endif
      <form method="POST" action="{{ route('login') }}">
        @csrf
        <div class="mb-3"><label class="form-label">Email</label>
          <div class="input-group"><span class="input-group-text"><i class="bi bi-envelope"></i></span>
          <input type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" required autofocus>
          @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div></div>
        <div class="mb-3"><label class="form-label">Password</label>
          <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span>
          <input type="password" name="password" class="form-control" required></div></div>
        <button class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i>Login</button>
      </form>
      @if(config('lapeace.registrasi'))
        <div class="text-center small mt-3">Belum punya akun? <a href="{{ route('daftar') }}">Daftar</a></div>
      @endif
    </div>
  </div>
</div>
</body>
</html>
