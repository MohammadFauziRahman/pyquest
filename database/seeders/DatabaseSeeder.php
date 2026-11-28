<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $teamAccounts = [
            ['name' => 'Mohammad Fauzi Rahman', 'email' => 'fauzi@pyquest.id'],
            ['name' => 'Rafly Rafiandy', 'email' => 'rafly@pyquest.id'],
            ['name' => 'Ahmad Shogie Pratama', 'email' => 'shogie@pyquest.id'],
            ['name' => 'Muhammad Yudi Fitriayadi', 'email' => 'yudi@pyquest.id'],
        ];

        foreach ($teamAccounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                [
                    'name' => $account['name'],
                    'password' => Hash::make('password'),
                ]
            );
        }
    }
}
