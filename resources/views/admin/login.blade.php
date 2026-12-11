<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Salisdev</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #0B0F19; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: #111827; border: 1px solid rgba(6, 182, 212, 0.3); border-radius: 1rem; width: 100%; max-width: 420px; }
        .btn-cyber { background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712; font-weight: 600; border: none; }
    </style>
</head>
<body class="p-3">
    <div class="login-card p-4 p-md-5 shadow-lg">
        <div class="text-center mb-4">
            <span class="d-inline-flex align-items-center justify-content-center rounded-3 mb-3" style="width: 48px; height: 48px; background: linear-gradient(135deg, #06B6D4, #3B82F6); color: #030712;">
                <i class="fa-solid fa-shield-halved fs-4"></i>
            </span>
            <h1 class="h4 fw-bold text-white mb-1">Salis<span class="text-info">dev</span> CMS</h1>
            <p class="small text-secondary mb-0">Sign in to manage Portfolios, AI Knowledge & Leads</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2 small">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label small text-light">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus class="form-control bg-dark border-secondary text-white" placeholder="admin@salisdev.com">
            </div>
            <div class="mb-3">
                <label class="form-label small text-light">Password</label>
                <input type="password" name="password" required class="form-control bg-dark border-secondary text-white" placeholder="••••••••">
            </div>
            <div class="form-check mb-4">
                <input type="checkbox" name="remember" id="remember" class="form-check-input">
                <label class="form-check-label small text-secondary" for="remember">Remember me</label>
            </div>
            <button type="submit" class="btn btn-cyber w-100 py-2">Sign In</button>
        </form>

        <div class="text-center mt-4">
            <a href="{{ route('home') }}" class="small text-info text-decoration-none"><i class="fa-solid fa-arrow-left me-1"></i>Back to salisdev.com</a>
        </div>
    </div>
</body>
</html>
