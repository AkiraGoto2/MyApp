<?php

namespace Database\Seeders;

use App\Models\Status;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Status::create(['title' => 'Новая']);
        Status::create(['title' => 'В процессе']);
        Status::create(['title' => 'Завершена']);
        Status::create(['title' => 'Отменена']);
        // User::factory(10)->create();

        User::create(
            [
                'firstname' => 'Admin',
                'middlename' => 'Admin',
                'lastname' => 'Admin',
                'email' => 'admin@example.com',
                'login' => 'administretor',
                'password' => Hash::make('administrator'),
                'tel' => '+7 (999) 999-99-99',
                'role' => 'admin',
            ]
        );
    }
}
