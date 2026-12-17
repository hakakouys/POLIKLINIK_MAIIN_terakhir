<x-layouts.app title="Riwayat Pendaftaran">
    <div class="flex flex-wrap items-center justify-between gap-3 mb-6">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Riwayat Pendaftaran</h1>
            <p class="mt-1 text-sm text-slate-500">Lihat seluruh data pendaftaran pemeriksaan Anda.</p>
        </div>
        <a href="{{ route('pasien.daftar') }}" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg">
            <i class="fas fa-plus"></i> Daftar Pemeriksaan
        </a>
    </div>

    <div class="card bg-base-100 shadow-md border">
        <div class="card-body p-0">
            <div class="overflow-x-auto">
                <table class="table table-zebra w-full">
                    <thead class="bg-slate-100 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Tanggal Daftar</th>
                            <th class="px-6 py-4">Poli & Dokter</th>
                            <th class="px-6 py-4">Jadwal</th>
                            <th class="px-6 py-4">No. Antrean</th>
                            <th class="px-6 py-4">Keluhan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($riwayats as $riwayat)
                            @php
                                $jadwal = $riwayat->jadwalPeriksa;
                                $dokter = $jadwal?->dokter;
                                $poli = $dokter?->poli;
                            @endphp
                            <tr class="hover:bg-slate-50 align-top">
                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $riwayat->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="font-semibold text-slate-800">{{ $poli?->nama_poli ?: '-' }}</div>
                                    <div class="text-sm text-slate-500">{{ $dokter?->nama ?: 'Dokter belum tersedia' }}</div>
                                </td>
                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    @if ($jadwal)
                                        <div class="font-semibold">{{ $jadwal->hari }}</div>
                                        <div class="text-sm">{{ \Illuminate\Support\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Illuminate\Support\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}</div>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <span class="badge badge-primary font-semibold">{{ $riwayat->no_antrian ?: '-' }}</span>
                                </td>
                                <td class="px-6 py-4 text-slate-600 min-w-56">
                                    {{ $riwayat->keluhan ?: 'Tidak ada keluhan.' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-14 text-slate-400">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <i class="fas fa-clipboard-list text-3xl"></i>
                                        <span>Belum ada riwayat pendaftaran.</span>
                                        <a href="{{ route('pasien.daftar') }}" class="link link-primary">Daftar pemeriksaan sekarang</a>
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
