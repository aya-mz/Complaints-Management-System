<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::query()->create([
            'name'=>'aya',
            'email'=>'aya.almzayek@gmail.com',
            'phone_number'=>'0940759183',
            'password'=>12345678,
        ]);
    }
}
