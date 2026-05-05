<!DOCTYPE html>
<html>
<head>
    <title>Data Kurikulum</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #4f46e5;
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
            padding: 30px;
            border-radius: 0 0 20px 20px;
            text-align: center;
        }

        .card {
            border-radius: 15px;
        }

        .btn-custom {
            background: var(--primary);
            color: white;
        }

        .btn-custom:hover {
            background: var(--secondary);
        }
    </style>
</head>
<body>

<!-- HEADER -->
<div class="header">
    <h2>📘 Data Kurikulum</h2>
</div>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-3">
        <a href="/" class="btn btn-secondary">⬅ Dashboard</a>
        <a href="/kelas" class="btn btn-custom">➡ Ke Kelas</a>
    </div>

    <div class="card shadow p-3">
        <table class="table table-bordered table-striped text-center">
            <thead class="table-primary">
                <tr>
                    <th>ID</th>
                    <th>Nama Kurikulum</th>
                    <th>Tahun</th>
                </tr>
            </thead>

            <tbody>
                @forelse($data as $d)
                <tr>
                    <td>{{ $d->id }}</td>
                    <td>{{ $d->nama_kurikulum }}</td>
                    <td>
                        <span class="badge bg-info text-dark">{{ $d->tahun }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="3">Data kosong</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>

</body>
</html>
