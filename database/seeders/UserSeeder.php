<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::updateOrCreate(
            ['username' => 'admin'], // 'name' yerine 'username' yazdık
            [
                'password' => \Illuminate\Support\Facades\Hash::make('123456'),
                'is_admin' => 1
            ]
        );
    }
}
