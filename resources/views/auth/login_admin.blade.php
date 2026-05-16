<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Kos Cilado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fce4ec; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { background: white; padding: 30px; border-radius: 20px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); width: 100%; max-width: 400px; text-align: center; }
        .btn-pink { background-color: #ec4899; color: white; border-radius: 10px; width: 100%; padding: 10px; border: none; }
        .btn-pink:hover { background-color: #db2777; color: white; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="mb-4" style="color: #ec4899; font-weight: bold;">Login Admin 🔐</h3>
        @if(session('error'))
            <div class="alert alert-danger small">{{ session('error') }}</div>
        @endif
        <form action="{{ route('login.admin.post') }}" method="POST">
            @csrf
            <div class="mb-3 text-start">
                <label class="form-label small">Email Admin</label>
                <input type="email" name="email" class="form-control" placeholder="admin@mail.com" required>
            </div>
            <div class="mb-4 text-start">
                <label class="form-label small">Password</label>
                <input type="password" name="password" class="form-control" placeholder="******" required>
            </div>
            <button type="submit" class="btn btn-pink">Masuk sebagai Admin</button>
        </form>
        <a href="{{ route('pilihan.login') }}" class="d-block mt-3 small text-secondary text-decoration-none">← Kembali</a>
    </div>
</body>
</html>