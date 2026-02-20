<x-app-layout>
    <x-slot name="header">Custom Rules — {{ $product->name }}</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.products.index') }}" class="text-sm text-gray-600 hover:text-gray-900">← Kembali ke Produk</a>
            <div class="text-sm text-gray-600">
                Type: <span class="font-semibold text-gray-900">{{ $product->type?->name }}</span> •
                Custom: <span class="font-semibold text-gray-900">{{ $product->custom_mode }}</span>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
            {{-- Form tambah rule --}}
            <div class="rounded-2xl border bg-white shadow-sm p-6">
                <div class="font-semibold text-gray-900 mb-4">Tambah Material Rule</div>

                <form method="POST" action="{{ route('admin.products.custom-rules.store', $product) }}" class="space-y-3">
                    @csrf

                    <div>
                        <label class="text-sm font-medium text-gray-700">Material</label>
                        <select name="material_id" class="mt-1 w-full rounded-xl border px-4 py-2 bg-white">
                            @foreach($materials as $m)
                                <option value="{{ $m->id }}" @selected(old('material_id')==$m->id)>
                                    {{ $m->name }} ({{ $m->category }} • stok {{ $m->stock_qty }})
                                </option>
                            @endforeach
                        </select>
                        @error('material_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                        @if($materials->count() === 0)
                            <div class="text-xs text-gray-500 mt-2">Semua material sudah dipakai atau tidak ada material aktif.</div>
                        @endif
                    </div>

                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="text-xs text-gray-600">Min</label>
                            <input name="min_qty" type="number" min="0" value="{{ old('min_qty', 0) }}"
                                   class="mt-1 w-full rounded-xl border px-3 py-2" />
                            @error('min_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Default</label>
                            <input name="default_qty" type="number" min="0" value="{{ old('default_qty', 0) }}"
                                   class="mt-1 w-full rounded-xl border px-3 py-2" />
                            @error('default_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                        <div>
                            <label class="text-xs text-gray-600">Max</label>
                            <input name="max_qty" type="number" min="0" value="{{ old('max_qty', 999) }}"
                                   class="mt-1 w-full rounded-xl border px-3 py-2" />
                            @error('max_qty') <div class="text-xs text-red-600 mt-1">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label class="text-sm font-medium text-gray-700">Extra Price / unit</label>
                            <input name="extra_price" type="number" min="0" value="{{ old('extra_price', 0) }}"
                                   class="mt-1 w-full rounded-xl border px-4 py-2" />
                        </div>
                        <div>
                            <label class="text-sm font-medium text-gray-700">Urutan</label>
                            <input name="sort_order" type="number" min="0" value="{{ old('sort_order', 0) }}"
                                   class="mt-1 w-full rounded-xl border px-4 py-2" />
                        </div>
                    </div>

                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_required" value="1" class="rounded border-gray-300"
                               @checked(old('is_required', false))>
                        Wajib dipilih
                    </label>

                    <label class="flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300"
                               @checked(old('is_active', true))>
                        Aktif
                    </label>

                    <button class="w-full rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700 disabled:opacity-50"
                            @disabled($materials->count()===0)>
                        Tambah Rule
                    </button>
                </form>
            </div>

            {{-- List rule --}}
            <div class="lg:col-span-2 rounded-2xl border bg-white shadow-sm overflow-hidden">
                <div class="p-6 border-b">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                        <div class="font-semibold text-gray-900">Daftar Rule</div>

                        <form method="GET" class="flex gap-2 w-full md:w-auto">
                            <input name="q" value="{{ $q }}" placeholder="Cari material..."
                                   class="flex-1 rounded-xl border px-4 py-2 bg-white" />
                            <select name="category" class="rounded-xl border px-4 py-2 bg-white">
                                <option value="">Semua</option>
                                @foreach($categories as $k => $label)
                                    <option value="{{ $k }}" @selected($category===$k)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <button class="rounded-xl bg-gray-900 text-white px-4 py-2 text-sm font-semibold hover:bg-black">
                                Filter
                            </button>
                        </form>
                    </div>
                </div>

                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="text-left p-3">Material</th>
                            <th class="text-left p-3">Qty</th>
                            <th class="text-right p-3">Extra</th>
                            <th class="text-left p-3">Flag</th>
                            <th class="text-right p-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rules as $r)
                            <tr class="border-t">
                                <td class="p-3">
                                    <div class="font-medium text-gray-900">{{ $r->material->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $r->material->category }} • stok {{ $r->material->stock_qty }} {{ $r->material->unit }}</div>
                                </td>
                                <td class="p-3 text-gray-700">
                                    min {{ $r->min_qty }} • def {{ $r->default_qty }} • max {{ $r->max_qty }}
                                </td>
                                <td class="p-3 text-right font-semibold text-gray-900">
                                    Rp {{ number_format((int)$r->extra_price, 0, ',', '.') }}
                                </td>
                                <td class="p-3">
                                    <div class="flex gap-2">
                                        @if($r->is_required)
                                            <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-indigo-50 text-indigo-700 border-indigo-100">Required</span>
                                        @endif
                                        @if(!$r->is_active)
                                            <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-gray-50 text-gray-700 border-gray-100">Inactive</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="p-3">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('admin.products.custom-rules.edit', [$product, $r]) }}"
                                           class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>

                                        <form method="POST" action="{{ route('admin.products.custom-rules.destroy', [$product, $r]) }}"
                                              onsubmit="return confirm('Hapus rule ini?')">
                                            @csrf @method('DELETE')
                                            <button class="px-3 py-1.5 rounded-lg border text-red-600 hover:bg-red-50">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="p-6 text-center text-gray-500">Belum ada rule untuk produk ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>