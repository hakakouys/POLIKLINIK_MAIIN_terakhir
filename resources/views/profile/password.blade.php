<x-layouts.app title="Ubah Password">
    <div class="max-w-2xl">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-slate-800">Ubah Password</h2>
            <p class="text-slate-500 mt-1">Gunakan password baru minimal 6 karakter.</p>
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
                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">Password Saat Ini</span>
                        <input type="password" name="current_password" class="input input-bordered w-full" required autocomplete="current-password">
                    </label>

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">Password Baru</span>
                        <input type="password" name="password" class="input input-bordered w-full" required minlength="6" autocomplete="new-password">
                    </label>

                    <label class="form-control">
                        <span class="label-text font-semibold mb-2">Konfirmasi Password Baru</span>
                        <input type="password" name="password_confirmation" class="input input-bordered w-full" required minlength="6" autocomplete="new-password">
                    </label>

                    <div class="flex justify-end">
                        <button type="submit" class="btn bg-[#2d4499] hover:bg-[#1e2d6b] text-white border-none rounded-lg px-5">
                            <i class="fas fa-key"></i> Simpan Password
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-layouts.app>
