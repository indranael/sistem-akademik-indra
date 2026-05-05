<!DOCTYPE html>
<html>
<head>
    <title>Sistem Akademik Indra</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;   /* warna utama */
            --secondary: #6366f1;
            --bg: #f5f7fb;
        }

        body {
            background: var(--bg);
            font-family: 'Segoe UI', sans-serif;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 40px 0;
            border-radius: 0 0 20px 20px;
            text-align: center;
        }

        .card-menu {
            border: none;
            border-radius: 15px;
            transition: 0.3s;
        }

        .card-menu:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .icon {
            font-size: 40px;
            margin-bottom: 10px;
        }

        .btn-custom {
            background: var(--primary);
            color: white;
            border-radius: 8px;
        }

        .btn-custom:hover {
            background: var(--secondary);
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h1>📚 Sistem Akademik Indra</h1>
    <p>Dashboard Menu Utama</p>
</div>

<!-- MENU -->
<div class="container mt-5">
    <div class="row text-center g-4">

        <div class="col-md-3">
            <div class="card card-menu p-3">
                <div class="card-body">
                    <div class="icon">📘</div>
                    <h5>Kurikulum</h5>
                    <a href="/kurikulum" class="btn btn-custom mt-2">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-menu p-3">
                <div class="card-body">
                    <div class="icon">🏫</div>
                    <h5>Kelas</h5>
                    <a href="/kelas" class="btn btn-custom mt-2">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-menu p-3">
                <div class="card-body">
                    <div class="icon">📅</div>
                    <h5>Jadwal</h5>
                    <a href="/jadwal" class="btn btn-custom mt-2">Masuk</a>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-menu p-3">
                <div class="card-body">
                    <div class="icon">📝</div>
                    <h5>Nilai</h5>
                    <a href="/nilai" class="btn btn-custom mt-2">Masuk</a>
                </div>
            </div>
        </div>

    </div>
</div>

</body>
</html>
