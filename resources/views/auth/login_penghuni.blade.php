<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Penghuni - Kos Cilado</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Desain Latar Belakang dan Layout Utama */
        body { 
            background-color: #fce4ec; /* Warna pink muda khas Cilado */
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px; 
        }

        /* Desain Kartu Login */
        .login-card { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
        }

        /* Tombol Custom Pink */
        .btn-outline-pink { 
            border: 2px solid #ec4899; 
            color: #ec4899; 
            border-radius: 10px; 
            width: 100%; 
            padding: 10px; 
            background: white; 
            font-weight: bold; 
            transition: 0.3s; 
        }

        .btn-outline-pink:hover { 
            background-color: #ec4899; 
            color: white; 
        }
        
        /* Posisi Icon Mata pada Input Password */
        .password-container { position: relative; }
        .toggle-password { 
            position: absolute; 
            right: 15px; 
            top: 50%; 
            transform: translateY(-50%); 
            cursor: pointer; 
            color: #ec4899; 
            z-index: 10; 
        }

        .pink-link { color: #ec4899; text-decoration: none; font-weight: 500; transition: 0.2s; }
        .pink-link:hover { color: #be185d; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-card">
        <h3 class="mb-2" style="color: #ec4899; font-weight: bold;">Pesan Kos Cilado ✨</h3>
        <p class="small text-muted mb-4">Silakan login untuk mulai memesan kamar</p>

        @if(session('success'))
            <div class="alert alert-success small py-2">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger small py-2">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login.penghuni.post') }}" method="POST">
            @csrf <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Email Anda</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       placeholder="nama@mail.com" value="{{ old('email') }}" required>
                @error('email')
                    <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Password</label>
                <div class="password-container">
                    <input type="password" id="password" name="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           placeholder="******" required>
                    <i class="bi bi-eye toggle-password" id="eyeIcon"></i>
                    @error('password')
                        <div class="invalid-feedback" style="font-size: 11px;">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label small text-muted" for="remember" style="cursor: pointer;">
                        Ingat Saya
                    </label>
                </div>
                <a href="https://wa.me/6289646338876?text=Halo%20Admin%20Cilado,%20saya%20lupa%20password" 
                   target="_blank" class="small pink-link">
                    Lupa Password?
                </a>
            </div>

            <button type="submit" class="btn btn-outline-pink w-100 mb-3">Masuk Sekarang</button>
        </form>

        <p class="small text-muted">
            Belum punya akun? <a href="{{ route('register.penghuni') }}" class="pink-link fw-bold">Daftar Sekarang</a>
        </p>

        <hr class="my-4" style="opacity: 0.1;">
        
        <a href="{{ route('pilihan.login') }}" class="small text-secondary text-decoration-none">
            <i class="bi bi-arrow-left"></i> Kembali ke Pilihan Login
        </a>
    </div>

    <script>
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('eyeIcon');

        eyeIcon.addEventListener('click', function() {
            // Cek tipe saat ini, jika password maka ubah ke text, begitu sebaliknya
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Mengubah icon mata sesuai status (terbuka/tertutup)
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    </script>
</body>
</html>