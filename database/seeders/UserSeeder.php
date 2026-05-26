<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ── ADMIN ──────────────────────────────────────────
        User::create([
            'name'     => 'Admin Poroz Institut',
            'email'    => 'porozsmo@gmail.com',
            'password' => Hash::make('admin123'),
            'role'     => 'admin',
            'phone'    => '0812-8833-4547',
            'city'     => 'Jakarta',
            'bio'      => 'Administrator platform Poroz Institut.',
        ]);
    }
}