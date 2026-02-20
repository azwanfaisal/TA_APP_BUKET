<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="space-y-6">
        {{-- Stats --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="rounded-2xl bg-white shadow-sm border p-5">
                <div class="text-sm text-gray-500">Order Hari Ini</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">0</div>
                <div class="mt-2 text-xs text-gray-500">Update otomatis nanti</div>
            </div>

            <div class="rounded-2xl bg-white shadow-sm border p-5">
                <div class="text-sm text-gray-500">Pending Payment</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">0</div>
                <div class="mt-2 text-xs text-gray-500">Butuh konfirmasi</div>
            </div>

            <div class="rounded-2xl bg-white shadow-sm border p-5">
                <div class="text-sm text-gray-500">Stok Menipis</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">0</div>
                <div class="mt-2 text-xs text-gray-500">Low stock alert</div>
            </div>

            <div class="rounded-2xl bg-white shadow-sm border p-5">
                <div class="text-sm text-gray-500">Penjualan Bulan Ini</div>
                <div class="mt-2 text-2xl font-semibold text-gray-900">Rp 0</div>
                <div class="mt-2 text-xs text-gray-500">Ringkasan</div>
            </div>
        </div>

        {{-- Content --}}
        <div class="rounded-2xl bg-white shadow-sm border p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h2>
                <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Lihat semua</a>
            </div>

            <div class="mt-4 text-sm text-gray-600">
                Belum ada aktivitas. Nanti di sini tampil order terbaru, pembayaran, dan stok.
            </div>
        </div>
    </div>
</x-app-layout>
