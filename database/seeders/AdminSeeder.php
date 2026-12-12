<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrNew([
            'email' => 'admin@sakuku.com',
        ]);

        $admin->forceFill([
            'name' => 'SakuKu Administrator',
            'password' => Hash::make('AdminSakuKu123!'),
            'role' => 'admin',
            'is_active' => true,
        ])->save();
    }
}