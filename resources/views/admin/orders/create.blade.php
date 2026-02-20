<x-app-layout>
    <x-slot name="header">Buat Order Offline</x-slot>

    <form method="POST" action="{{ route('admin.orders.store') }}" class="space-y-6">
        @csrf

        <div class="rounded-2xl border bg-white p-6 shadow-sm space-y-4">

            <div>
                <label class="text-sm font-medium">Customer</label>
                <select name="customer_id" class="mt-1 w-full rounded-xl border px-4 py-2">
                    <option value="">Guest</option>
                    @foreach($customers as $c)
                        <option value="{{ $c->id }}">{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Produk</label>
                <select name="product_id" class="mt-1 w-full rounded-xl border px-4 py-2">
                    @foreach($products as $p)
                        <option value="{{ $p->id }}">
                            {{ $p->name }} (Rp {{ number_format($p->base_price,0,',','.') }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="text-sm font-medium">Qty Produk</label>
                <input type="number" name="qty" value="1"
                       class="mt-1 w-full rounded-xl border px-4 py-2" />
            </div>

            <div>
                <label class="text-sm font-medium">Catatan</label>
                <textarea name="notes"
                          class="mt-1 w-full rounded-xl border px-4 py-2"></textarea>
            </div>

            <button class="w-full rounded-xl bg-indigo-600 text-white px-4 py-2 font-semibold hover:bg-indigo-700">
                Simpan Order
            </button>
        </div>
    </form>
</x-app-layout>