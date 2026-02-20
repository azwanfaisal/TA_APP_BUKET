@php
    $role = auth()->user()->role ?? 'customer';
@endphp

<nav class="px-4 py-4 space-y-2"
     x-data="{
        openTransaksi: true,
        openMaster: true
     }">

    {{-- Dashboard --}}
    <x-sidebar-link href="#" :active="request()->is('dashboard')">
        <x-slot name="icon">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l9-9 9 9v9a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H9v9a2 2 0 01-2 2H5a2 2 0 01-2-2v-9z" />
            </svg>
        </x-slot>
        Dashboard
    </x-sidebar-link>

    @if($role === 'owner')
        {{-- TRANSAKSI (collapsible) --}}
        <div class="pt-4">
            <button type="button"
                    class="w-full flex items-center justify-between px-2 py-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase"
                    @click="openTransaksi = !openTransaksi">
                <span>Transaksi</span>
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4 transition"
                     :class="openTransaksi ? 'rotate-180' : ''"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="openTransaksi" x-transition class="mt-2 space-y-2">
                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 14h6m-6-4h6m-7 12l-2 2V3l2 2 2-2 2 2 2-2 2 2V22l-2-2-2 2-2-2-2 2z" />
                        </svg>
                    </x-slot>
                    Orders
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10v1m0 9v1m8-6a8 8 0 11-16 0 8 8 0 0116 0z" />
                        </svg>
                    </x-slot>
                    Payments
                </x-sidebar-link>
            </div>
        </div>

        {{-- MASTER DATA (collapsible) --}}
        <div class="pt-4">
            <button type="button"
                    class="w-full flex items-center justify-between px-2 py-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase"
                    @click="openMaster = !openMaster">
                <span>Master Data</span>
                <svg xmlns="http://www.w3.org/2000/svg"
                     class="h-4 w-4 transition"
                     :class="openMaster ? 'rotate-180' : ''"
                     fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
            </button>

            <div x-show="openMaster" x-transition class="mt-2 space-y-2">
                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </x-slot>
                    Product Types
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2h-3l-1-2H10L9 5H6a2 2 0 00-2 2v6m16 0l-8 5-8-5m16 0l-8-5-8 5" />
                        </svg>
                    </x-slot>
                    Produk
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4l9 5-9 5-9-5 9-5zM3 14l9 5 9-5" />
                        </svg>
                    </x-slot>
                    Materials & Stok
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H2v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 10-6 0 3 3 0 006 0z" />
                        </svg>
                    </x-slot>
                    Customers
                </x-sidebar-link>
            </div>
        </div>

        {{-- LAPORAN (optional) --}}
        <div class="pt-5">
            <div class="px-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase">Laporan</div>
        </div>

        <x-sidebar-link href="#" :active="false">
            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3v18m4-16v16M7 7v14m8-10v10" />
                </svg>
            </x-slot>
            Laporan Penjualan
        </x-sidebar-link>

        <x-sidebar-link href="#" :active="false">
            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                </svg>
            </x-slot>
            Laporan Stok
        </x-sidebar-link>

    @else
        {{-- CUSTOMER MENU --}}
        <div class="pt-5">
            <div class="px-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase">Belanja</div>
        </div>

        <x-sidebar-link href="#" :active="false">
            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14l-1 13H6L5 8zM9 8a3 3 0 016 0" />
                </svg>
            </x-slot>
            Katalog
        </x-sidebar-link>

        <x-sidebar-link href="#" :active="false">
            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6a2 2 0 012 2v14H7V7a2 2 0 012-2z" />
                </svg>
            </x-slot>
            Pesanan Saya
        </x-sidebar-link>

        <x-sidebar-link href="#" :active="false">
            <x-slot name="icon">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
            </x-slot>
            Cek Status Pesanan
        </x-sidebar-link>
    @endif

    <div class="pt-4 border-t">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                Logout
            </button>
        </form>
    </div>
</nav>
