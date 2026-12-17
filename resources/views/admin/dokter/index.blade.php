<x-layouts.app title="Manajemen Dokter">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Manajemen Dokter</h2>
        <div class="flex flex-wrap justify-end gap-2">
            <a href="{{ route('dokter.export.pdf') }}" class="btn btn-outline border-red-500 text-red-600 hover:bg-red-500 hover:border-red-500 hover:text-white rounded-lg">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
            <a href="{{ route('dokter.export.excel') }}" class="btn btn-outline border-emerald-500 text-emerald-600 hover:bg-emerald-500 hover:border-emerald-500 hover:text-white rounded-lg">
                <i class="fas fa-file-excel"></i> Excel
            </a>
            <a href="{{ route('dokter.create') }}" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-5"><i class="fas fa-plus"></i> Tambah Dokter</a>
        </div>
    </div>
    <div class="card bg-base-100 shadow-md border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr><th class="px-6 py-4">Nama</th><th class="px-6 py-4">Email</th><th class="px-6 py-4">No. HP</th><th class="px-6 py-4">Poli</th><th class="px-6 py-4 text-right">Aksi</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($dokters as $dokter)
                            <tr class="hover:bg-slate-50">
                                <td class="px-6 py-4 font-semibold text-slate-800">{{ $dokter->nama }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $dokter->email }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $dokter->no_hp ?: '-' }}</td>
                                <td class="px-6 py-4 text-slate-500">{{ $dokter->poli?->nama_poli ?: '-' }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('dokter.edit', $dokter) }}" class="btn btn-sm bg-amber-500 hover:bg-amber-600 text-white border-none rounded-lg px-4"><i class="fas fa-pen-to-square"></i> Edit</a>
                                        <form action="{{ route('dokter.destroy', $dokter) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus dokter ini?')" class="btn btn-sm bg-red-500 hover:bg-red-600 text-white border-none rounded-lg px-4"><i class="fas fa-trash"></i> Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center py-14 text-slate-400">Belum ada data dokter.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4">{{ $dokters->links() }}</div>
        </div>
    </div>
</x-layouts.app>
