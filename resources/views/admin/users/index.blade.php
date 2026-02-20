<x-app-layout>
    <x-slot name="header">Manajemen User</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="rounded-xl border bg-white p-4 text-sm text-red-700">{{ session('error') }}</div>
        @endif

        <div class="flex items-center justify-between gap-3">
            <form method="GET" class="flex-1 max-w-md">
                <input name="q" value="{{ $q }}" placeholder="Cari nama/email..."
                       class="w-full rounded-xl border px-4 py-2 bg-white" />
            </form>

            <a href="{{ route('admin.users.create') }}"
               class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                + Tambah User
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="text-left p-3">Nama</th>
                    <th class="text-left p-3">Email</th>
                    <th class="text-left p-3">Role</th>
                    <th class="text-right p-3">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @foreach($users as $u)
                    <tr class="border-t">
                        <td class="p-3 font-medium text-gray-900">{{ $u->name }}</td>
                        <td class="p-3 text-gray-700">{{ $u->email }}</td>
                        <td class="p-3">
                            <span class="inline-flex px-2 py-1 rounded-full text-xs border
                                {{ $u->role === 'owner' ? 'bg-indigo-50 text-indigo-700 border-indigo-100' : 'bg-gray-50 text-gray-700 border-gray-100' }}">
                                {{ $u->role }}
                            </span>
                        </td>
                        <td class="p-3">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.users.edit', $u) }}"
                                   class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">Edit</a>

                                <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                      onsubmit="return confirm('Hapus user ini?')">
                                    @csrf @method('DELETE')
                                    <button class="px-3 py-1.5 rounded-lg border text-red-600 hover:bg-red-50">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

            <div class="p-3">
                {{ $users->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
