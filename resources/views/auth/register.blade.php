<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Sign Up - WKWK</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-black d-flex align-items-center justify-content-center min-vh-100">
  <div class="card bg-dark border-0 rounded-0 p-4 shadow" style="width: 100%; max-width: 380px;">
    <div class="card-body p-2">
      <h2 class="fw-bold text-white mb-4 font-monospace">WK</h2>
      <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="mb-3">
          <input type="text" name="name" value="{{ old('name') }}" class="form-control bg-black text-white border-0 rounded-0 py-2 @error('name') is-invalid @enderror" placeholder="Username" required autofocus>
          @error('name')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <input type="email" name="email" value="{{ old('email') }}" class="form-control bg-black text-white border-0 rounded-0 py-2 @error('email') is-invalid @enderror" placeholder="Email" required>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control bg-black text-white border-0 rounded-0 py-2 @error('password') is-invalid @enderror" placeholder="Password" required>
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="mb-3">
          <input type="password" name="password_confirmation" class="form-control bg-black text-white border-0 rounded-0 py-2" placeholder="Konfirmasi Password" required>
        </div>
        <hr class="border-secondary my-3">
        <div class="d-grid mb-3">
          <button type="submit" class="btn btn-info text-white fw-semibold rounded-1 py-2 font-monospace">Sign Up</button>
        </div>
        <p class="text-center text-light small mb-0">
          Sudah punya akun? <a href="{{ route('login') }}" class="text-info text-decoration-none">Login</a>
        </p>
      </form>
    </div>
  </div>
</body>
</html>