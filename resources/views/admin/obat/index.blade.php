<x-layouts.app title="Manajemen Obat">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Manajemen Obat</h2>

        <div class="flex flex-wrap justify-end gap-2">
            <a href="{{ route('obat.export.pdf') }}" class="btn btn-outline border-red-500 text-red-600 hover:bg-red-500 hover:border-red-500 hover:text-white rounded-lg">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('obat.export.excel') }}" class="btn btn-outline border-emerald-500 text-emerald-600 hover:bg-emerald-500 hover:border-emerald-500 hover:text-white rounded-lg">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <a href="{{ route('obat.create') }}"
                class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-5">
                <i class="fas fa-plus"></i>
                Tambah Obat
            </a>
        </div>
    </div>

    @if (session('message'))
        <div class="alert alert-{{ session('type', 'success') }} mb-4 rounded-xl shadow-sm" role="alert">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    <div class="card bg-base-100 shadow-md border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Nama Obat</th>
                            <th class="px-6 py-4">Kemasan</th>
                            <th class="px-6 py-4">Harga</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($obats as $obat)
                            <tr class="hover:bg-slate-50 transition">
                                <td class="px-6 py-4 text-slate-500">{{ $obat->id }}</td>
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $obat->nama_obat }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $obat->kemasan ?: '-' }}</td>
                                <td class="px-6 py-4 text-slate-500">Rp {{ number_format($obat->harga, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('obat.edit', $obat->id) }}"
                                            class="btn btn-sm bg-amber-500 hover:bg-amber-600 text-white border-none rounded-lg px-4">
                                            <i class="fas fa-pen-to-square"></i>
                                            Edit
                                        </a>
                                        <form action="{{ route('obat.destroy', $obat->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                onclick="return confirm('Yakin ingin menghapus obat ini?')"
                                                class="btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none rounded-lg px-4">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-inbox text-3xl"></i>
                                        <span>Belum ada data obat</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-layouts.app>
