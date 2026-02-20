<x-app-layout>
    <x-slot name="header">Detail Customer</x-slot>

    <div class="space-y-4">
        @if(session('success'))
            <div class="rounded-xl border bg-white p-4 text-sm text-green-700">{{ session('success') }}</div>
        @endif

        <div class="flex items-center justify-between">
            <a href="{{ route('admin.customers.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Kembali
            </a>

            <a href="{{ route('admin.customers.edit', $customer) }}"
               class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                Edit
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm p-6">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="text-xl font-semibold text-gray-900">{{ $customer->name }}</div>
                    <div class="text-sm text-gray-500 mt-1">
                        Terhubung akun:
                        <span class="font-medium text-gray-800">
                            {{ $customer->user_id ? 'Ya' : 'Tidak' }}
                        </span>
                        @if($customer->user)
                            <span class="text-gray-400">—</span>
                            <span class="text-gray-700">{{ $customer->user->email }}</span>
                        @endif
                    </div>
                </div>

                <div class="h-12 w-12 rounded-2xl bg-gray-100 flex items-center justify-center font-semibold text-gray-700">
                    {{ strtoupper(substr($customer->name, 0, 1)) }}
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div class="rounded-xl border bg-gray-50 p-4">
                    <div class="text-gray-500">Phone</div>
                    <div class="mt-1 font-medium text-gray-900">{{ $customer->phone ?? '-' }}</div>
                </div>

                <div class="rounded-xl border bg-gray-50 p-4">
                    <div class="text-gray-500">Email</div>
                    <div class="mt-1 font-medium text-gray-900">{{ $customer->email ?? ($customer->user->email ?? '-') }}</div>
                </div>

                <div class="rounded-xl border bg-gray-50 p-4 md:col-span-2">
                    <div class="text-gray-500">Alamat</div>
                    <div class="mt-1 font-medium text-gray-900">
                        {{ $customer->address ?? '-' }}
                    </div>
                    <div class="mt-2 text-gray-600">
                        {{ $customer->city ?? '-' }}, {{ $customer->province ?? '-' }} — {{ $customer->postal_code ?? '-' }}
                    </div>
                </div>

                <div class="rounded-xl border bg-gray-50 p-4 md:col-span-2">
                    <div class="text-gray-500">Notes</div>
                    <div class="mt-1 text-gray-800 whitespace-pre-line">{{ $customer->notes ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
