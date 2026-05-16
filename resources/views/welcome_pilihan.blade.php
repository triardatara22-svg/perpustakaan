<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Selamat Datang - Kos Cilado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #fce4ec 0%, #fbcfe8 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .choice-card {
            background: white;
            padding: 40px;
            border-radius: 30px;
            box-shadow: 0 10px 25px rgba(236, 72, 153, 0.2);
            text-align: center;
            max-width: 500px;
            width: 90%;
        }
        .btn-choice {
            padding: 15px 30px;
            border-radius: 15px;
            font-weight: bold;
            font-size: 1.1rem;
            transition: 0.3s;
            width: 100%;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
        }
        .btn-admin {
            background-color: #ec4899;
            color: white;
        }
        .btn-admin:hover {
            background-color: #db2777;
            color: white;
            transform: translateY(-3px);
        }
        .btn-penghuni {
            background-color: white;
            color: #ec4899;
            border: 2px solid #ec4899;
        }
        .btn-penghuni:hover {
            background-color: #fff1f2;
            transform: translateY(-3px);
        }
        .logo-home {
            background: white;
            width: 80px;
            height: 80px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            font-size: 2.5rem;
        }
    </style>
</head>
<body>

<div class="choice-card">
    <div class="logo-home">🏠</div>
    <h2 style="color: #ec4899; font-weight: bold;">Kos Cilado</h2>
    <p class="text-secondary mb-4">Silakan pilih akses masuk ke sistem</p>

    <a href="{{ route('login.penghuni') }}" class="btn-choice btn-penghuni">
        <i class="fas fa-user-edit"></i> Masuk untuk Pesan Kos
    </a>

    <a href="{{ route('login.admin') }}" class="btn-choice btn-admin">
        <i class="fas fa-user-shield"></i> Masuk sebagai Admin
    </a>
    
    <p class="mt-3 small text-muted">© 2026 Manajemen Kos Cilado</p>
</div>

</body>
</html>