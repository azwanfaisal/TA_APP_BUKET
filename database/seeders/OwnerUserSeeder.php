<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class OwnerUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@moysbouquet.test'], // ganti email ini
            [
                'name' => 'Owner Moys Bouquet',
                'password' => Hash::make('password'), // ganti sebelum production
                'role' => 'owner',
            ]
        );
    }
}
