<x-app-layout>
    <x-slot name="header">Materials & Stok</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
            <form method="GET" class="flex-1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <input name="q" value="{{ $q }}" placeholder="Cari nama / SKU..."
                           class="w-full rounded-xl border px-4 py-2 bg-white" />

                    <select name="category" class="w-full rounded-xl border px-4 py-2 bg-white">
                        <option value="">Semua Kategori</option>
                        <option value="flower" @selected($category==='flower')>Bunga</option>
                        <option value="money"  @selected($category==='money')>Uang</option>
                        <option value="snack"  @selected($category==='snack')>Snack</option>
                        <option value="wrap"   @selected($category==='wrap')>Wrapping</option>
                        <option value="addon"  @selected($category==='addon')>Add-on</option>
                        <option value="other"  @selected($category==='other')>Lainnya</option>
                    </select>

                    <select name="stock" class="w-full rounded-xl border px-4 py-2 bg-white">
                        <option value="">Semua Stok</option>
                        <option value="low" @selected($stock==='low')>Stok Menipis</option>
                        <option value="out" @selected($stock==='out')>Stok Habis</option>
                    </select>
                </div>

                <div class="mt-3 flex gap-2">
                    <button class="rounded-xl bg-gray-900 text-white px-4 py-2 text-sm font-semibold hover:bg-black">
                        Filter
                    </button>
                    <a href="{{ route('admin.materials.index') }}"
                       class="rounded-xl border px-4 py-2 text-sm font-semibold hover:bg-gray-50">
                        Reset
                    </a>
                </div>
            </form>

            <a href="{{ route('admin.materials.create') }}"
               class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                + Tambah Material
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left p-3">Nama</th>
                    <th class="text-left p-3">Kategori</th>
                    <th class="text-left p-3">Unit</th>
                    <th class="text-left p-3">Stok</th>
                    <th class="text-left p-3">Status</th>
                    <th class="text-right p-3">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($materials as $m)
                    @php
                        $isLow = $m->stock_qty <= $m->low_stock_threshold;
                    @endphp
                    <tr class="border-t">
                        <td class="p-3">
                            <div class="font-medium text-gray-900">{{ $m->name }}</div>
                            <div class="text-xs text-gray-500">{{ $m->sku ?? '—' }}</div>
                        </td>
                        <td class="p-3 text-gray-700">{{ ucfirst($m->category) }}</td>
                        <td class="p-3 text-gray-700">{{ $m->unit }}</td>
                        <td class="p-3">
                            <span class="font-semibold {{ $isLow ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $m->stock_qty }}
                            </span>
                            <span class="text-gray-500">/ min {{ $m->low_stock_threshold }}</span>
                        </td>
                        <td class="p-3">
                            @if($m->is_active)
                                <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-indigo-50 text-indigo-700 border-indigo-100">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-gray-50 text-gray-700 border-gray-100">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="p-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.materials.edit', $m) }}"
                                   class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>

                                <form method="POST" action="{{ route('admin.materials.destroy', $m) }}"
                                      onsubmit="return confirm('Hapus material ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg border text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">Belum ada material.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $materials->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
