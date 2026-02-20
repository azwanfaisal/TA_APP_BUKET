<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->string('q')->toString();

        $customers = Customer::query()
            ->with('user')
            ->when($q, function ($query) use ($q) {
                $query->where(function ($w) use ($q) {
                    $w->where('name', 'like', "%{$q}%")
                      ->orWhere('phone', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                })
                ->orWhereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.customers.index', compact('customers', 'q'));
    }

    public function show(Customer $customer)
    {
        $customer->load('user');
        return view('admin.customers.show', compact('customer'));
    }

    public function edit(Customer $customer)
    {
        $customer->load('user');
        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'phone' => ['nullable','string','max:30'],
            'email' => ['nullable','email','max:255'],
            'address' => ['nullable','string'],
            'postal_code' => ['nullable','string','max:10'],
            'city' => ['nullable','string','max:100'],
            'province' => ['nullable','string','max:100'],
            'notes' => ['nullable','string'],
        ]);

        $customer->update($data);

        // optional: sinkron ke users kalau customer punya user_id
        if ($customer->user) {
            $customer->user->update([
                'name' => $customer->name,
                'email' => $customer->email ?? $customer->user->email,
            ]);
        }

        return redirect()
            ->route('admin.customers.show', $customer)
            ->with('success', 'Data customer berhasil diupdate.');
    }
}
