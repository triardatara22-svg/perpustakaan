<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kos Cilado</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Mengatur tampilan latar belakang agar terpusat dan berwarna pink lembut */
        body { background: #fce4ec; height: 100vh; display: flex; align-items: center; justify-content: center; }
        
        /* Desain kartu login dengan sudut membulat (border-radius) dan bayangan halus */
        .login-card { 
            background: white; 
            padding: 40px; 
            border-radius: 25px; 
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.1); 
            width: 100%; 
            max-width: 400px; 
        }

        /* Tombol utama dengan warna pink solid dan efek hover */
        .btn-pink { 
            background: #ec4899; 
            color: white; 
            border-radius: 12px; 
            padding: 12px; 
            font-weight: bold; 
            border: none; 
        }
        .btn-pink:hover { 
            background: #db2777; 
            color: white; 
        }

        /* Desain khusus untuk input field agar seragam dengan tema aplikasi */
        .form-control { 
            border-radius: 12px; 
            border: 1px solid #fbcfe8; 
            padding: 12px; 
        }

        /* Mengatur desain khusus untuk fitur show/hide password */
        .input-group-text { 
            border-radius: 0 12px 12px 0; 
            background: white; 
            border: 1px solid #fbcfe8; 
            cursor: pointer; 
        }
        #password { border-radius: 12px 0 0 12px; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="text-center mb-4">
        <h3 style="color:#ec4899; font-weight:bold;">🏠 Kos Cilado</h3>
        <p class="text-secondary">Silakan masuk ke sistem</p>
    </div>

    @if(session('error'))
        <div class="alert alert-danger small">{{ session('error') }}</div>
    @endif

    <form action="{{ route('login.post') }}" method="POST">
        @csrf <div class="mb-3">
            <label class="small fw-bold">Email</label>
            <input type="email" name="email" class="form-control" placeholder="admin@kos.com" required>
        </div>

        <div class="mb-4">
            <label class="small fw-bold">Password</label>
            <div class="input-group">
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                <span class="input-group-text" onclick="togglePassword()">
                    <i class="bi bi-eye-fill" id="toggleIcon"></i>
                </span>
            </div>
        </div>

        <button type="submit" class="btn btn-pink w-100 shadow-sm">Masuk Sekarang</button>
    </form>
</div>

<script>
    function togglePassword() {
        const passwordField = document.getElementById("password");
        const icon = document.getElementById("toggleIcon");
        
        // Cek jika tipe input adalah 'password', ubah ke 'text' agar terbaca, dan sebaliknya
        if (passwordField.type === "password") {
            passwordField.type = "text";
            // Mengganti icon mata saat password terlihat
            icon.classList.replace("bi-eye-fill", "bi-eye-slash-fill");
        } else {
            passwordField.type = "password";
            // Mengganti kembali icon mata saat password disembunyikan
            icon.classList.replace("bi-eye-slash-fill", "bi-eye-fill");
        }
    }
</script>

</body>
</html>