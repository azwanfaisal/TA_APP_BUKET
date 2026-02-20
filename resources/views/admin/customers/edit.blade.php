<x-app-layout>
    <x-slot name="header">Edit Customer</x-slot>

    <div class="space-y-4 max-w-3xl">
        <div class="flex items-center justify-between">
            <a href="{{ route('admin.customers.show', $customer) }}" class="text-sm text-gray-600 hover:text-gray-900">
                ← Kembali
            </a>
        </div>

        <div class="rounded-2xl border bg-white shadow-sm p-6">
            <form method="POST" action="{{ route('admin.customers.update', $customer) }}" class="space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="text-sm font-medium text-gray-700">Nama</label>
                        <input name="name" value="{{ old('name', $customer->name) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('name') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Phone</label>
                        <input name="phone" value="{{ old('phone', $customer->phone) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('phone') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Email</label>
                        <input name="email" type="email" value="{{ old('email', $customer->email) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('email') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Kode Pos</label>
                        <input name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('postal_code') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-700">Alamat</label>
                        <textarea name="address" rows="3"
                                  class="mt-1 w-full rounded-xl border px-4 py-2">{{ old('address', $customer->address) }}</textarea>
                        @error('address') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Kota</label>
                        <input name="city" value="{{ old('city', $customer->city) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('city') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div>
                        <label class="text-sm font-medium text-gray-700">Provinsi</label>
                        <input name="province" value="{{ old('province', $customer->province) }}"
                               class="mt-1 w-full rounded-xl border px-4 py-2" />
                        @error('province') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>

                    <div class="md:col-span-2">
                        <label class="text-sm font-medium text-gray-700">Notes</label>
                        <textarea name="notes" rows="4"
                                  class="mt-1 w-full rounded-xl border px-4 py-2">{{ old('notes', $customer->notes) }}</textarea>
                        @error('notes') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2">
                    <a href="{{ route('admin.customers.show', $customer) }}"
                       class="px-4 py-2 rounded-xl border hover:bg-gray-50">Batal</a>

                    <button class="px-4 py-2 rounded-xl bg-indigo-600 text-white font-semibold hover:bg-indigo-700">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
