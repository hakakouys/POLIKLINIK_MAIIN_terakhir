<x-layouts.app title="Ubah Profil">
    <div class="max-w-3xl">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Ubah Profil</h2>
            <p class="text-slate-500 mt-1">Perbarui informasi pribadi akun Anda.</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-error mb-4 rounded-xl shadow-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="card bg-base-100 shadow-md border">
            <div class="card-body">
                <form method="POST" action="{{ route('profile.update') }}" class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @csrf
                    @method('PUT')

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">Nama Lengkap</span>
                        <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="input input-bordered w-full" required>
                    </label>

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">Email</span>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" class="input input-bordered w-full" required>
                    </label>

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">No. KTP</span>
                        <input type="text" name="no_ktp" value="{{ old('no_ktp', $user->no_ktp) }}" class="input input-bordered w-full" maxlength="16">
                    </label>

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">No. HP</span>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="input input-bordered w-full">
                    </label>

                    <label class="form-control md:col-span-2">
                        <span class="label-text font-semibold mb-2">Alamat</span>
                        <textarea name="alamat" class="textarea textarea-bordered w-full" rows="3">{{ old('alamat', $user->alamat) }}</textarea>
                    </label>

                    <div class="md:col-span-2 flex justify-end">
                        <button type="submit" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-5">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
