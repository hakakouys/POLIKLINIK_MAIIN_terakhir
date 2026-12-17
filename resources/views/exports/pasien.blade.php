<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Pasien</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #1f2937; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { color: #6b7280; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h1>Data Pasien</h1>
    <p>Poliklinik — {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>No. Rekam Medis</th><th>Nama</th><th>No. KTP</th><th>No. HP</th><th>Email</th><th>Alamat</th></tr></thead>
        <tbody>
            @forelse ($pasiens as $pasien)
                <tr><td>{{ $pasien->no_rm ?: '-' }}</td><td>{{ $pasien->nama }}</td><td>{{ $pasien->no_ktp ?: '-' }}</td><td>{{ $pasien->no_hp ?: '-' }}</td><td>{{ $pasien->email }}</td><td>{{ $pasien->alamat ?: '-' }}</td></tr>
            @empty
                <tr><td colspan="6">Belum ada data pasien.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
