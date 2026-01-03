<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;'); // foreign keys ignore
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;'); // foreign keys back


        DB::table('users')->insert([
            [
                'name' => 'Business Owner',
                'username' => 'zakir_jarir',
                'email' => 'zakirjarir@gmail.com',
                'phone' => '01700000001',
                'password' => Hash::make('123456'),

                'account_type' => 1, // Business
                'status' => 1,
                'account_status' => 1,

                'subscription_id' => null,

                'email_verified_at' => now(),
                'last_login_at' => null,
                'last_login_ip' => null,

                'locale' => 'bn',
                'theme' => 'dark',

                'image' => null,
                'designation' => 'Owner',

                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Normal User',
                'username' => 'normal_user',
                'email' => 'user@hisabpos.com',
                'phone' => '01700000002',
                'password' => Hash::make('123456'),

                'account_type' => 2, // Normal
                'status' => 1,
                'account_status' => 1,

                'subscription_id' => null,

                'email_verified_at' => null,
                'last_login_at' => null,
                'last_login_ip' => null,

                'locale' => 'bn',
                'theme' => 'dark',

                'image' => null,
                'designation' => null,

                'remember_token' => Str::random(10),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
