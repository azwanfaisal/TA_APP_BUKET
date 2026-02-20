<x-app-layout>
    <x-slot name="header">Edit Material</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-2xl">
        <form method="POST" action="{{ route('admin.materials.update', $material) }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Nama</label>
                    <input name="name" value="{{ old('name', $material->name) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Kategori</label>
                    <select name="category" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                        @foreach($categories as $key => $label)
                            <option value="{{ $key }}" @selected(old('category', $material->category)===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('category') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Unit</label>
                    <input name="unit" value="{{ old('unit', $material->unit) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('unit') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Stok</label>
                    <input name="stock_qty" type="number" min="0" value="{{ old('stock_qty', $material->stock_qty) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('stock_qty') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Batas Stok Menipis</label>
                    <input name="low_stock_threshold" type="number" min="0"
                           value="{{ old('low_stock_threshold', $material->low_stock_threshold) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('low_stock_threshold') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Harga Modal (opsional)</label>
                    <input name="cost_price" type="number" min="0" value="{{ old('cost_price', $material->cost_price) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('cost_price') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Urutan</label>
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $material->sort_order) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('sort_order') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                       @checked(old('is_active', $material->is_active))>
                Aktif
            </label>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.materials.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>
                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
