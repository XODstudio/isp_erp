<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@isp.co.id'],
            [
                'name' => 'Admin Operasional ISP',
                'password' => Hash::make('isp2026'),
            ]
        );
    }
}
