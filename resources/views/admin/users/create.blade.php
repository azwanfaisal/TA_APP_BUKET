<x-app-layout>
    <x-slot name="header">Tambah User</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium text-gray-700">Nama</label>
                <input name="name" value="{{ old('name') }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Email</label>
                <input name="email" type="email" value="{{ old('email') }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Role</label>
                <select name="role" class="mt-1 w-full rounded-xl border px-4 py-2">
                    <option value="customer" @selected(old('role')==='customer')>customer</option>
                    <option value="owner" @selected(old('role')==='owner')>owner</option>
                </select>
                @error('role') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Password</label>
                <input name="password" type="password" class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('password') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Konfirmasi Password</label>
                <input name="password_confirmation" type="password" class="mt-1 w-full rounded-xl border px-4 py-2" />
            </div>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.users.index') }}" class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>
                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
