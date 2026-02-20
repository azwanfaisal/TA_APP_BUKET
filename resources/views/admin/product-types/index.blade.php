<x-app-layout>
    <x-slot name="header">Product Types</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex items-center justify-between gap-3">
            <form method="GET" class="flex-1 max-w-md">
                <input name="q" value="{{ $q }}" placeholder="Cari product type..."
                       class="w-full rounded-xl border px-4 py-2 bg-white" />
            </form>

            <a href="{{ route('admin.product-types.create') }}"
               class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                + Tambah
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Nama</th>
                        <th class="text-left p-3">Slug</th>
                        <th class="text-left p-3">Status</th>
                        <th class="text-left p-3">Urutan</th>
                        <th class="text-right p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($types as $t)
                    <tr class="border-t">
                        <td class="p-3 font-medium text-gray-900">{{ $t->name }}</td>
                        <td class="p-3 text-gray-700">{{ $t->slug }}</td>
                        <td class="p-3">
                            @if($t->is_active)
                                <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-indigo-50 text-indigo-700 border-indigo-100">
                                    Active
                                </span>
                            @else
                                <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-gray-50 text-gray-700 border-gray-100">
                                    Inactive
                                </span>
                            @endif
                        </td>
                        <td class="p-3 text-gray-700">{{ $t->sort_order }}</td>
                        <td class="p-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.product-types.edit', $t) }}"
                                   class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">
                                    Edit
                                </a>

                                <form method="POST" action="{{ route('admin.product-types.destroy', $t) }}"
                                      onsubmit="return confirm('Hapus product type ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg border text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-6 text-center text-gray-500">Belum ada data.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $types->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
