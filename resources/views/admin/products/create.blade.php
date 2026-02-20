<x-app-layout>
    <x-slot name="header">Tambah Produk</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-3xl">
        <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Product Type</label>
                    <select name="product_type_id" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                        @foreach($types as $t)
                            <option value="{{ $t->id }}" @selected(old('product_type_id')==$t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('product_type_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Mode Custom</label>
                    <select name="custom_mode" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                        @foreach($modes as $key => $label)
                            <option value="{{ $key }}" @selected(old('custom_mode', 'none')===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('custom_mode') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Nama Produk</label>
                    <input name="name" value="{{ old('name') }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" placeholder="Contoh: Buket Mawar Medium" />
                    @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Harga Dasar</label>
                    <input name="base_price" type="number" min="0" value="{{ old('base_price', 0) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    @error('base_price') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Urutan</label>
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
                    <textarea name="description" rows="4"
                              class="mt-1 w-full rounded-xl border px-4 py-2">{{ old('description') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Gambar (opsional)</label>
                    <input type="file" name="image" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white" />
                    <div class="text-xs text-gray-500 mt-1">Max 2MB (jpg/png/webp).</div>
                    @error('image') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                       @checked(old('is_active', true))>
                Aktif
            </label>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>
                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
