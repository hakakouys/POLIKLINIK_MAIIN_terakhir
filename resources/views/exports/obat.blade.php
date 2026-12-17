<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Data Obat</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1f2937; }
        h1 { font-size: 18px; margin-bottom: 4px; }
        p { color: #6b7280; margin-top: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 18px; }
        th, td { border: 1px solid #d1d5db; padding: 7px; text-align: left; }
        th { background: #e5e7eb; }
        .number { text-align: right; }
    </style>
</head>
<body>
    <h1>Data Obat</h1>
    <p>Poliklinik — {{ now()->format('d/m/Y H:i') }}</p>
    <table>
        <thead><tr><th>ID</th><th>Nama Obat</th><th>Kemasan</th><th>Harga</th></tr></thead>
        <tbody>
            @forelse ($obats as $obat)
                <tr><td>{{ $obat->id }}</td><td>{{ $obat->nama_obat }}</td><td>{{ $obat->kemasan ?: '-' }}</td><td class="number">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td></tr>
            @empty
                <tr><td colspan="4">Belum ada data obat.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
