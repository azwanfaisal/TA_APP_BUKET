<x-app-layout>
    <x-slot name="header">Edit Produk</x-slot>

    <div class="rounded-2xl border bg-white shadow-sm p-6 max-w-3xl">
        <form method="POST" action="{{ route('admin.products.update', $product) }}" enctype="multipart/form-data" class="space-y-4">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-sm font-medium text-gray-700">Product Type</label>
                    <select name="product_type_id" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                        @foreach($types as $t)
                            <option value="{{ $t->id }}" @selected(old('product_type_id', $product->product_type_id)==$t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    @error('product_type_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Mode Custom</label>
                    <select name="custom_mode" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                        @foreach($modes as $key => $label)
                            <option value="{{ $key }}" @selected(old('custom_mode', $product->custom_mode)===$key)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Nama Produk</label>
                    <input name="name" value="{{ old('name', $product->name) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Slug</label>
                    <input name="slug" value="{{ old('slug', $product->slug) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                    <div class="text-xs text-gray-500 mt-1">Spasi akan otomatis jadi minus.</div>
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Harga Dasar</label>
                    <input name="base_price" type="number" min="0" value="{{ old('base_price', $product->base_price) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                </div>

                <div>
                    <label class="text-sm font-medium text-gray-700">Urutan</label>
                    <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $product->sort_order) }}"
                           class="mt-1 w-full rounded-xl border px-4 py-2" />
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Deskripsi (opsional)</label>
                    <textarea name="description" rows="4"
                              class="mt-1 w-full rounded-xl border px-4 py-2">{{ old('description', $product->description) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="text-sm font-medium text-gray-700">Gambar</label>

                    @if($product->image_path)
                        <div class="mt-2 flex items-center gap-3">
                            <img src="{{ asset('storage/'.$product->image_path) }}" class="h-16 w-16 rounded-xl object-cover border" />
                            <label class="flex items-center gap-2 text-sm text-gray-700">
                                <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                                Hapus gambar saat ini
                            </label>
                        </div>
                    @endif

                    <input type="file" name="image" class="mt-3 w-full rounded-xl border px-4 py-2 bg-white" />
                </div>
            </div>

            <label class="flex items-center gap-2 text-sm text-gray-700">
                <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                       @checked(old('is_active', $product->is_active))>
                Aktif
            </label>

            <div class="flex justify-end gap-2">
                <a href="{{ route('admin.products.index') }}"
                   class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>
                <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                    Update
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
