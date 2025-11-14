<?php

namespace Database\Seeders;

use App\Models\admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        admin::query()->create([
            'name'=>'Gadmin',
            'email'=>'admin@gmail.com',
            'password'=>'adminpassword12345678',
        ]);
    }
}
