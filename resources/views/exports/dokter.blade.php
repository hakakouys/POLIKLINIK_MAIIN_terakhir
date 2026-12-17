<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Dokter</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { color: #6b7280; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #d1d5db; padding: 7px; text-align: left; }
        th { background: #e5e7eb; }
    </style>
</head>
<body>
    <h1>Data Dokter</h1>
    <p>Poliklinik — {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>Nama</th><th>Email</th><th>No. KTP</th><th>No. HP</th><th>Poli</th></tr></thead>
        <tbody>
            @forelse ($dokters as $dokter)
                <tr><td>{{ $dokter->nama }}</td><td>{{ $dokter->email }}</td><td>{{ $dokter->no_ktp ?: '-' }}</td><td>{{ $dokter->no_hp ?: '-' }}</td><td>{{ $dokter->poli?->nama_poli ?: '-' }}</td></tr>
            @empty
                <tr><td colspan="5">Belum ada data dokter.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
