<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('users')->insert([
        'login' => 'Admin26',
        'password' => bcrypt('Demo20'),
        'fio' => 'Администратор системы',
        'phone' => '+79999999999',
        'email' => 'admin@conference.rf',
        'role' => 'admin',
        'created_at' => now(),
        'updated_at' => now(),
    ]);
    }
}
