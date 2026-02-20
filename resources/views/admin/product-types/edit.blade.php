<x-app-layout>
    <x-slot name="header">Edit Product Type</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-xl">
        <form method="POST" action="{{ route('admin.product-types.update', $type) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label class="text-sm font-medium text-gray-700">Nama</label>
                <input name="name" value="{{ old('name', $type->name) }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Slug</label>
                <input name="slug" value="{{ old('slug', $type->slug) }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                <div class="text-xs text-gray-500 mt-1">Slug dipakai untuk identitas URL. Spasi akan otomatis jadi tanda minus.</div>
                @error('slug') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <div>
                <label class="text-sm font-medium text-gray-700">Urutan (sort order)</label>
                <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $type->sort_order) }}"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
                @error('sort_order') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                       @checked(old('is_active', $type->is_active))>
                Aktif
            </label>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.product-types.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>

                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
