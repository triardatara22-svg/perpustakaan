<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Penghuni - Kos Cilado</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    
    <style>
        /* Mengatur tampilan dasar body dengan tema warna pink pastel */
        body { 
            background-color: #fce4ec; 
            min-height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            padding: 20px; 
        }

        /* Styling kartu pendaftaran agar terlihat melayang (shadow) dan modern */
        .register-card { 
            background: white; 
            padding: 30px; 
            border-radius: 20px; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
            width: 100%; 
            max-width: 400px; 
            text-align: center; 
        }

        /* Tombol pendaftaran dengan gaya outline pink yang berubah warna saat hover */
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

        /* Memberikan efek warna pink saat input sedang aktif (focus) */
        .form-control:focus { 
            border-color: #f472b6; 
            box-shadow: 0 0 0 0.25rem rgba(236, 72, 153, 0.25); 
        }

        .pink-link { color: #ec4899; text-decoration: none; font-weight: 500; }
        .pink-link:hover { color: #be185d; text-decoration: underline; }
    </style>
</head>
<body>
    <div class="register-card">
        <h3 class="mb-2" style="color: #ec4899; font-weight: bold;">Daftar Kos Cilado ✨</h3>
        <p class="small text-muted mb-4">Lengkapi data untuk memesan kamar</p>

        <form action="{{ route('register.penghuni.post') }}" method="POST">
            @csrf <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Nama Lengkap</label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                       placeholder="Contoh: Budi Santoso" value="{{ old('name') }}" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3 text-start">
                <label class="form-label small fw-bold">Email Aktif</label>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" 
                       placeholder="nama@mail.com" value="{{ old('email') }}" required>
                @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-4 text-start">
                <label class="form-label small fw-bold">Password</label>
                <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                       placeholder="Min. 6 Karakter" required>
                @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-outline-pink w-100 mb-3">Daftar Sekarang</button>
        </form>

        <p class="small text-muted">
            Sudah punya akun? <a href="{{ route('login.penghuni') }}" class="pink-link fw-bold">Login di sini</a>
        </p>
    </div>
</body>
</html>