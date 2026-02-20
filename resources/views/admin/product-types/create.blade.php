<x-app-layout>
    <x-slot name="header">Tambah Product Type</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.product-types.store') }}" class="space-y-4">
            @csrf

            <div>
                <label class="text-sm font-medium text-gray-700">Nama</label>
                <input name="name" value="{{ old('name') }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" placeholder="Contoh: Buket Bunga" />
                @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Urutan (sort order)</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('sort_order') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                       @checked(old('is_active', true))>
                Aktif
            </label>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.product-types.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>

                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
