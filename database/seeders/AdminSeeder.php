<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::updateOrCreate(
            ['email' => 'admin@jelajah.id'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('JelajahAdmin123!'),
            ]
        );
    }
}
