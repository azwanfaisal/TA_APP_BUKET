<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Registered;
use App\Models\Customer;

class CreateCustomerProfile
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        // hanya untuk customer
        if (($user->role ?? 'customer') !== 'customer') {
            return;
        }

        Customer::firstOrCreate(
            ['user_id' => $user->id],
            [
                'name'  => $user->name,
                'email' => $user->email,
                'phone' => null,
            ]
        );
    }
}
