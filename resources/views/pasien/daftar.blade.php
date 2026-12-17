<x-layouts.app title="Pendaftaran Periksa">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-slate-800">Pendaftaran Periksa</h1>
        <p class="mt-1 text-sm text-slate-500">Pilih poli dan jadwal pemeriksaan yang tersedia.</p>
    </div>

    @if (session('message'))
        <div class="alert alert-{{ session('type', 'info') }} mb-6 rounded-xl shadow-sm">
            <i class="fas fa-circle-check"></i>
            <span>{{ session('message') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-error mb-6 rounded-xl shadow-sm">
            <i class="fas fa-circle-exclamation"></i>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card border bg-base-100 shadow-md">
        <div class="card-body">
            <form action="{{ route('pasien.daftar.submit') }}" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="id_poli" class="mb-2 block text-sm font-semibold text-slate-700">Poli</label>
                    <select id="id_poli" name="id_poli" class="select select-bordered w-full" required>
                        <option value="">-- Pilih Poli --</option>
                        @foreach ($polis as $poli)
                            <option value="{{ $poli->id }}" @selected(old('id_poli') == $poli->id)>
                                {{ $poli->nama_poli }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="id_jadwal" class="mb-2 block text-sm font-semibold text-slate-700">Jadwal Pemeriksaan</label>
                    <select id="id_jadwal" name="id_jadwal" class="select select-bordered w-full" required disabled>
                        <option value="">-- Pilih poli terlebih dahulu --</option>
                        @foreach ($jadwals as $jadwal)
                            @if ($jadwal->dokter && $jadwal->dokter->poli)
                                <option value="{{ $jadwal->id }}" data-poli="{{ $jadwal->dokter->id_poli }}"
                                    @selected(old('id_jadwal') == $jadwal->id)>
                                    {{ $jadwal->dokter->nama }} — {{ $jadwal->hari }},
                                    {{ \Illuminate\Support\Carbon::parse($jadwal->jam_mulai)->format('H:i') }}–{{ \Illuminate\Support\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
                                </option>
                            @endif
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="keluhan" class="mb-2 block text-sm font-semibold text-slate-700">Keluhan</label>
                    <textarea id="keluhan" name="keluhan" rows="4" class="textarea textarea-bordered w-full"
                        placeholder="Tuliskan keluhan Anda (opsional)">{{ old('keluhan') }}</textarea>
                </div>

                <div class="flex justify-end">
                    <button type="submit" class="btn bg-[#2d4499] text-white hover:bg-[#1e2d6b]" id="submitButton" disabled>
                        <i class="fas fa-paper-plane"></i>
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            const poliSelect = document.getElementById('id_poli');
            const jadwalSelect = document.getElementById('id_jadwal');
            const submitButton = document.getElementById('submitButton');
            const jadwalOptions = [...jadwalSelect.querySelectorAll('option[data-poli]')];
            const oldJadwal = @json(old('id_jadwal'));

            function updateJadwalOptions() {
                const poliId = poliSelect.value;
                jadwalSelect.value = '';
                jadwalSelect.disabled = !poliId;
                submitButton.disabled = true;

                jadwalOptions.forEach((option) => {
                    const visible = option.dataset.poli === poliId;
                    option.hidden = !visible;
                    option.disabled = !visible;
                    if (visible && option.value === oldJadwal) jadwalSelect.value = oldJadwal;
                });

                if (poliId) {
                    jadwalSelect.options[0].textContent = jadwalOptions.some(option => option.dataset.poli === poliId)
                        ? '-- Pilih Jadwal --'
                        : '-- Tidak ada jadwal tersedia --';
                }
                submitButton.disabled = !jadwalSelect.value;
            }

            poliSelect.addEventListener('change', updateJadwalOptions);
            jadwalSelect.addEventListener('change', () => {
                submitButton.disabled = !jadwalSelect.value;
            });
            updateJadwalOptions();
        </script>
    @endpush
</x-layouts.app>
