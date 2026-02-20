<x-app-layout>
    <x-slot name="header">Edit Rule — {{ $product->name }}</x-slot>

    <div class="space-y-4 max-w-2xl">
        <a href="{{ route('admin.products.custom-rules.index', $product) }}" class="text-sm text-gray-600 hover:text-gray-900">
            ← Kembali
        </a>

        <div class="rounded-2xl border bg-white shadow-sm p-6">
            <div class="mb-4">
                <div class="font-semibold text-gray-900">{{ $rule->material->name }}</div>
                <div class="text-sm text-gray-500">{{ $rule->material->category }} • stok {{ $rule->material->stock_qty }} {{ $rule->material->unit }}</div>
            </div>

            <form method="POST" action="{{ route('admin.products.custom-rules.update', [$product, $rule]) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-3 gap-2">
                    <div>
                        <label class="text-xs text-gray-600">Min</label>
                        <input name="min_qty" type="number" min="0" value="{{ old('min_qty', $rule->min_qty) }}"
                               class="mt-1 w-full rounded-xl border px-3 py-2" />
                        @error('min_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-xs text-gray-600">Default</label>
                        <input name="default_qty" type="number" min="0" value="{{ old('default_qty', $rule->default_qty) }}"
                               class="mt-1 w-full rounded-xl border px-3 py-2" />
                        @error('default_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                    <div>
                        <label class="text-xs text-gray-600">Max</label>
                        <input name="max_qty" type="number" min="0" value="{{ old('max_qty', $rule->max_qty) }}"
                               class="mt-1 w-full rounded-xl border px-3 py-2" />
                        @error('max_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Extra Price / unit</label>
                        <input name="extra_price" type="number" min="0" value="{{ old('extra_price', $rule->extra_price) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Urutan</label>
                        <input name="sort_order" type="number" min="0" value="{{ old('sort_order', $rule->sort_order) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                    </div>
                </div>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_required" value="1" class="rounded border-gray-300"
                           @checked(old('is_required', $rule->is_required))>
                    Wajib dipilih
                </label>

                <label class="flex items-center gap-2 text-sm text-gray-700">
                    <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                           @checked(old('is_active', $rule->is_active))>
                    Aktif
                </label>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.products.custom-rules.index', $product) }}"
                       class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>
                    <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>