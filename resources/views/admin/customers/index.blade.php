<x-app-layout>
    <x-slot name="header">Master Data Customers</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between gap-3">
            <form method="GET" class="flex-1 max-w-md">
                <input name="q" value="{{ $q }}" placeholder="Cari nama / phone / email..."
                       class="w-full rounded-xl border px-4 py-2 bg-white" />
            </form>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="text-left p-3">Nama</th>
                        <th class="text-left p-3">Phone</th>
                        <th class="text-left p-3">Email</th>
                        <th class="text-left p-3">Terhubung Akun</th>
                        <th class="text-right p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($customers as $c)
                        <tr class="border-t">
                            <td class="p-3 font-medium text-gray-900">{{ $c->name }}</td>
                            <td class="p-3 text-gray-700">{{ $c->phone ?? '-' }}</td>
                            <td class="p-3 text-gray-700">{{ $c->email ?? ($c->user->email ?? '-') }}</td>
                            <td class="p-3">
                                @if($c->user_id)
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-indigo-50 text-indigo-700 border-indigo-100">
                                        Ya
                                    </span>
                                @else
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs border bg-gray-50 text-gray-700 border-gray-100">
                                        Tidak
                                    </span>
                                @endif
                            </td>
                            <td class="p-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('admin.customers.show', $c) }}"
                                       class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Detail</a>

                                    <a href="{{ route('admin.customers.edit', $c) }}"
                                       class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="p-6 text-center text-gray-500">Belum ada customer.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $customers->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
