<x-app-layout>
    <x-slot name="header">Orders</x-slot>

    <div class="space-y-4">

        <div class="flex justify-between items-center">
            <a href="{{ route('admin.orders.create') }}"
               class="rounded-xl bg-indigo-600 text-white px-4 py-2 text-sm font-semibold hover:bg-indigo-700">
                + Buat Order Offline
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 text-gray-600">
                <tr>
                    <th class="p-3 text-left">Order No</th>
                    <th class="p-3 text-left">Customer</th>
                    <th class="p-3 text-right">Total</th>
                    <th class="p-3 text-left">Status</th>
                    <th class="p-3 text-left">Payment</th>
                    <th class="p-3 text-right">Aksi</th>
                </tr>
                </thead>

                <tbody>
                @forelse($orders as $o)
                    <tr class="border-t">
                        <td class="p-3 font-medium">{{ $o->order_no }}</td>
                        <td class="p-3">{{ $o->customer?->name ?? '-' }}</td>
                        <td class="p-3 text-right font-semibold">
                            Rp {{ number_format($o->total,0,',','.') }}
                        </td>
                        <td class="p-3">{{ ucfirst($o->status) }}</td>
                        <td class="p-3">{{ ucfirst($o->payment_status) }}</td>
                        <td class="p-3 text-right">
                            <a href="{{ route('admin.orders.show',$o) }}"
                               class="px-3 py-1.5 rounded-lg border hover:bg-gray-50">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-6 text-center text-gray-500">
                            Belum ada order.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            <div class="p-3">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</x-app-layout>