<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            ['name' => 'demo_manager',  'email' => 'manager@gsiarealty.test',  'level' => 2, 'status' => 'active'],
            ['name' => 'demo_employee', 'email' => 'employee@gsiarealty.test', 'level' => 1, 'status' => 'active'],
            ['name' => 'demo_inactive', 'email' => 'inactive@gsiarealty.test', 'level' => 1, 'status' => 'inactive'],
            ['name' => 'joshadmin', 'email' => 'joshe@gsiarealty.test', 'level' => 2, 'status' => 'active'],
        ];

        Model::unguarded(function () use ($accounts) {
            Model::withoutEvents(function () use ($accounts) {
                foreach ($accounts as $account) {
                    User::updateOrCreate(
                        ['email' => $account['email']],
                        $account + ['password' => Hash::make('Demo@12345')]
                    );
                }
            });
        });
    }
}