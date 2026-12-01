<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@bookstore.test'],
            [
                'name' => 'Bookstore Administrator',
                'username' => 'admin',
                'password' => 'Admin@12345', 
                'is_admin' => true,
            ]
        );

        $this->call(BookSeeder::class, false, ['admin' => $admin]);
    }
}
