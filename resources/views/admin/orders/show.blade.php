<x-app-layout>
    <x-slot name="header">Order Detail</x-slot>

    <div class="space-y-6">

        <div class="rounded-2xl border bg-white p-6 shadow-sm">
            <div class="text-lg font-semibold">{{ $order->order_no }}</div>
            <div class="text-sm text-gray-500">
                Customer: {{ $order->customer?->name ?? 'Guest' }}
            </div>
        </div>

        <div class="rounded-2xl border bg-white p-6 shadow-sm">
            <h3 class="font-semibold mb-3">Items</h3>

            @foreach($order->items as $item)
                <div class="border-b pb-3 mb-3">
                    <div class="font-medium">{{ $item->product_name }}</div>
                    <div class="text-sm text-gray-600">
                        Qty: {{ $item->qty }}
                    </div>

                    @foreach($item->materials as $m)
                        <div class="text-xs text-gray-500">
                            - {{ $m->material_name }} ({{ $m->qty }})
                        </div>
                    @endforeach

                    <div class="text-right font-semibold mt-2">
                        Rp {{ number_format($item->line_total,0,',','.') }}
                    </div>
                </div>
            @endforeach
        </div>

        <div class="rounded-2xl border bg-white p-6 shadow-sm">
            <h3 class="font-semibold mb-3">Pembayaran</h3>

            @foreach($order->payments as $p)
                <div class="text-sm">
                    Rp {{ number_format($p->amount,0,',','.') }}
                    ({{ $p->method }})
                </div>
            @endforeach

            <form method="POST" action="{{ route('admin.orders.payment',$order) }}" class="mt-4 flex gap-2">
                @csrf
                <input type="number" name="amount"
                       placeholder="Jumlah"
                       class="rounded-xl border px-3 py-2" />

                <select name="method" class="rounded-xl border px-3 py-2">
                    <option value="cash">Cash</option>
                    <option value="transfer">Transfer</option>
                    <option value="qris">QRIS</option>
                </select>

                <button class="rounded-xl bg-indigo-600 text-white px-4 py-2">
                    Tambah
                </button>
            </form>

            <div class="mt-3 text-right font-semibold">
                Total: Rp {{ number_format($order->total,0,',','.') }} <br>
                Paid: Rp {{ number_format($order->paid_amount,0,',','.') }}
            </div>
        </div>

    </div>
</x-app-layout>