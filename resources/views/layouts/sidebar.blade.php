@php
    $role = auth()->user()->role ?? 'customer';
@endphp

<aside class="hidden md:flex md:w-72 md:flex-col md:fixed md:inset-y-0 z-40">
    <div class="h-full bg-white/80 backdrop-blur border-r shadow-sm flex flex-col">

        {{-- Brand --}}
        <div class="h-16 flex items-center px-6 border-b">
            <a href="#" class="flex items-center gap-3">
                <div
                    class="h-10 w-10 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-500 text-white flex items-center justify-center font-bold">
                    MB
                </div>
                <div class="leading-tight">
                    <div class="font-semibold text-gray-900">Moys Bouquet</div>
                    <div class="text-xs text-gray-500">Dashboard</div>
                </div>
            </a>
        </div>

        {{-- Menu --}}
        <nav class="flex-1 px-4 py-4 space-y-2 overflow-y-auto" x-data="{
            openTransaksi: false,
            openMaster: true
        }">

            {{-- Dashboard --}}
            <x-sidebar-link href="#" :active="request()->is('dashboard')">
                <x-slot name="icon">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 12l9-9 9 9v9a2 2 0 01-2 2h-4a2 2 0 01-2-2V12H9v9a2 2 0 01-2 2H5a2 2 0 01-2-2v-9z" />
                    </svg>
                </x-slot>
                Dashboard
            </x-sidebar-link>

            @if ($role === 'owner')
                {{-- MASTER DATA (collapsible) --}}
                <div class="pt-4">
                    <button type="button"
                        class="w-full flex items-center justify-between px-2 py-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase"
                        @click="openMaster = !openMaster">
                        <span>Master Data</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition"
                            :class="openMaster ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    {{-- ✅ Semua submenu Master Data taruh di dalam x-show --}}
                    <div x-show="openMaster" x-transition class="mt-2 space-y-2">

                        <x-sidebar-link href="{{ route('admin.users.index') }}" :active="request()->routeIs('admin.users.*')">
                            <x-slot name="icon">
                                {{-- icon users --}}
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H2v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 10-6 0 3 3 0 006 0z" />
                                </svg>
                            </x-slot>
                            Manajemen Users
                        </x-sidebar-link>

                        <x-sidebar-link href="{{ route('admin.customers.index') }}" :active="request()->routeIs('admin.customers.*')">
                            <x-slot name="icon">
                                <!-- icon users -->
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 20h5v-2a4 4 0 00-4-4h-1m-4 6H2v-2a4 4 0 014-4h1m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 4a3 3 0 10-6 0 3 3 0 006 0z" />
                                </svg>
                            </x-slot>
                            Customers
                        </x-sidebar-link>

                        <x-sidebar-link href="{{ route('admin.product-types.index') }}" :active="false">
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 6h16M4 12h16M4 18h16" />
                                </svg>
                            </x-slot>
                            Product Types
                        </x-sidebar-link>

                        <x-sidebar-link href="{{ route('admin.materials.index') }}" :active="false">
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 4l9 5-9 5-9-5 9-5zM3 14l9 5 9-5" />
                                </svg>
                            </x-slot>
                            Materials & Stok
                        </x-sidebar-link>

                        <x-sidebar-link href="{{ route('admin.products.index') }}" :active="false">
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M20 13V7a2 2 0 00-2-2h-3l-1-2H10L9 5H6a2 2 0 00-2 2v6m16 0l-8 5-8-5m16 0l-8-5-8 5" />
                                </svg>
                            </x-slot>
                            Produk
                        </x-sidebar-link>
                    </div>
                </div>

                {{-- TRANSAKSI (collapsible) --}}
                <div class="pt-4">
                    <button type="button"
                        class="w-full flex items-center justify-between px-2 py-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase"
                        @click="openTransaksi = !openTransaksi">
                        <span>Transaksi</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transition"
                            :class="openTransaksi ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="openTransaksi" x-collapse class="mt-2 space-y-2">
                        <x-sidebar-link href="{{ route('admin.orders.index') }}" :active="false">
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 14h6m-6-4h6m-7 12l-2 2V3l2 2 2-2 2 2 2-2 2 2V22l-2-2-2 2-2-2-2 2z" />
                                </svg>
                            </x-slot>
                            Orders
                        </x-sidebar-link>

                        <x-sidebar-link href="#" :active="false">
                            <x-slot name="icon">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-10v1m0 9v1m8-6a8 8 0 11-16 0 8 8 0 0116 0z" />
                                </svg>
                            </x-slot>
                            Payments
                        </x-sidebar-link>
                    </div>
                </div>

                {{-- LAPORAN (optional, non-collapsible) --}}
                <div class="pt-5">
                    <div class="px-2 text-[11px] tracking-wider font-semibold text-gray-400 uppercase">Laporan</div>
                </div>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 3v18m4-16v16M7 7v14m8-10v10" />
                        </svg>
                    </x-slot>
                    Laporan Penjualan
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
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
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M5 8h14l-1 13H6L5 8zM9 8a3 3 0 016 0" />
                        </svg>
                    </x-slot>
                    Katalog
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5h6a2 2 0 012 2v14H7V7a2 2 0 012-2z" />
                        </svg>
                    </x-slot>
                    Pesanan Saya
                </x-sidebar-link>

                <x-sidebar-link href="#" :active="false">
                    <x-slot name="icon">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </x-slot>
                    Cek Status Pesanan
                </x-sidebar-link>
            @endif
        </nav>

        {{-- Footer user --}}
        <div class="border-t p-4">
            <div class="flex items-center gap-3">
                <div
                    class="h-10 w-10 rounded-2xl bg-gray-100 flex items-center justify-center font-semibold text-gray-700">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>

                <div class="min-w-0">
                    <div class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</div>
                    <div class="text-xs text-gray-500 truncate">{{ auth()->user()->email }}</div>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit"
                    class="w-full rounded-xl border bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">
                    Logout
                </button>
            </form>
        </div>
    </div>
</aside>
