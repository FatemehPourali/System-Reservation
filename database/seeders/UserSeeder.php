<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'name'              => 'user_1',
            'email'             => 'user_1@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 1,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'user_2',
            'email'             => 'user_2@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 1,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'user_3',
            'email'             => 'user_3@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 1,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'user_4',
            'email'             => 'user_4@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 1,
            'remember_token'    => Str::random(10),
        ]);

    }
}
