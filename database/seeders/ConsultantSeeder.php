<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ConsultantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate([
            'name'              => 'consultant_5',
            'email'             => 'consultant_5@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'consultant_6',
            'email'             => 'consultant_6@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'consultant_7',
            'email'             => 'consultant_7@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);

        User::updateOrCreate([
            'name'              => 'consultant_8',
            'email'             => 'consultant_8@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);


        User::updateOrCreate([
            'name'              => 'consultant_9',
            'email'             => 'consultant_9@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);


        User::updateOrCreate([
            'name'              => 'consultant_10',
            'email'             => 'consultant_10@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);



        User::updateOrCreate([
            'name'              => 'consultant_11',
            'email'             => 'consultant_11@gmail.com',
            'email_verified_at' => now(),
            'password'          => bcrypt('password123'),
            'role_id'           => 2,
            'remember_token'    => Str::random(10),
        ]);
    }
}
