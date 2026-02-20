<x-app-layout>
    <x-slot name="header">Produk</x-slot>

    <div class="space-y-4">
        @if (session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <form method="GET" class="flex-1">
                <div class="grid grid-cols-1 gap-3 md:grid-cols-3">
                    <input
                        name="q"
                        value="{{ $q }}"
                        placeholder="Cari nama / slug..."
                        class="w-full rounded-xl border bg-white px-4 py-2"
                    />

                    <select name="type" class="w-full rounded-xl border bg-white px-4 py-2">
                        <option value="">Semua Product Type</option>
                        @foreach ($types as $t)
                            <option value="{{ $t->id }}" @selected((string) $type === (string) $t->id)>
                                {{ $t->name }}
                            </option>
                        @endforeach
                    </select>

                    <select name="active" class="w-full rounded-xl border bg-white px-4 py-2">
                        <option value="">Semua Status</option>
                        <option value="1" @selected($active === '1')>Active</option>
                        <option value="0" @selected($active === '0')>Inactive</option>
                    </select>
                </div>

                <div class="mt-3 flex gap-2">
                    <button
                        type="submit"
                        class="rounded-xl bg-gray-900 px-4 py-2 text-sm font-semibold text-white hover:bg-black"
                    >
                        Filter
                    </button>

                    <a
                        href="{{ route('admin.products.index') }}"
                        class="rounded-xl border px-4 py-2 text-sm font-semibold hover:bg-gray-50"
                    >
                        Reset
                    </a>
                </div>
            </form>

            <a
                href="{{ route('admin.products.create') }}"
                class="rounded-xl bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700"
            >
                + Tambah Produk
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border bg-white shadow-sm">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-3 text-left">Produk</th>
                        <th class="p-3 text-left">Type</th>
                        <th class="p-3 text-left">Custom</th>
                        <th class="p-3 text-right">Harga</th>
                        <th class="p-3 text-left">Status</th>
                        <th class="p-3 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($products as $p)
                        <tr class="border-t">
                            <td class="p-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center overflow-hidden rounded-xl bg-gray-100"
                                    >
                                        @if ($p->image_path)
                                            <img
                                                src="{{ asset('storage/' . $p->image_path) }}"
                                                class="h-full w-full object-cover"
                                                alt="{{ $p->name }}"
                                            />
                                        @else
                                            <span class="text-xs text-gray-500">IMG</span>
                                        @endif
                                    </div>

                                    <div>
                                        <div class="font-medium text-gray-900">{{ $p->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $p->slug }}</div>
                                    </div>
                                </div>
                            </td>

                            <td class="p-3 text-gray-700">
                                {{ $p->type?->name ?? '-' }}
                            </td>

                            <td class="p-3 text-gray-700">
                                {{ $p->custom_mode }}
                            </td>

                            <td class="p-3 text-right font-semibold text-gray-900">
                                Rp {{ number_format((int) $p->base_price, 0, ',', '.') }}
                            </td>

                            <td class="p-3">
                                @if ($p->is_active)
                                    <span
                                        class="inline-flex rounded-full border border-indigo-100 bg-indigo-50 px-2 py-1 text-xs text-indigo-700"
                                    >
                                        Active
                                    </span>
                                @else
                                    <span
                                        class="inline-flex rounded-full border border-gray-100 bg-gray-50 px-2 py-1 text-xs text-gray-700"
                                    >
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td class="p-3">
                                <div class="flex justify-end gap-2">
                                    <a
                                        href="{{ route('admin.products.custom-rules.index', $p) }}"
                                        class="rounded-lg border px-3 py-1.5 hover:bg-gray-50"
                                    >
                                        Custom Rules
                                    </a>

                                    <a
                                        href="{{ route('admin.products.edit', $p) }}"
                                        class="rounded-lg border px-3 py-1.5 hover:bg-gray-50"
                                    >
                                        Edit
                                    </a>

                                    <form
                                        method="POST"
                                        action="{{ route('admin.products.destroy', $p) }}"
                                        onsubmit="return confirm('Hapus produk ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="rounded-lg border px-3 py-1.5 text-red-600 hover:bg-red-50"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">
                                Belum ada produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $products->links() }}
            </div>
        </div>
    </div>
</x-app-layout>