<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run()
    {
        $admins = [
            ['username' => 'admin', 'password' => Hash::make('admin123')],
            ['username' => 'staff', 'password' => Hash::make('staff123')],
        ];

        foreach ($admins as $admin) {
            Admin::firstOrCreate(['username' => $admin['username']], $admin);
        }
    }
}

