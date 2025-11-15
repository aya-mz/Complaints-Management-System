<?php

namespace Database\Seeders;

use App\Models\employee;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class EmployeesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $employees = [
            [

            ],
            [
                'first_name' => 'Sara',
                'father_name' => 'Ahmad',
                'last_name' => 'Khalil',
                'email' => 'sara.khalil@example.com',
                'government_id' => 1,
                'is_active' => true,
                'password' => Hash::make('password1234'),
            ],
            [
                'first_name' => 'Omar',
                'father_name' => 'Faisal',
                'last_name' => 'Saleh',
                'email' => 'omar.saleh@example.com',
                'government_id' => 2,
                'is_active' => true,
                'password' => Hash::make('password1235'),
            ],
            [
                'first_name' => 'Lina',
                'father_name' => 'Hussein',
                'last_name' => 'Nasser',
                'email' => 'lina.nasser@example.com',
                'government_id' => 2,
                'is_active' => true,
                'password' => Hash::make('password1236'),
            ],
            [
                'first_name' => 'Khaled',
                'father_name' => 'Sami',
                'last_name' => 'Omar',
                'email' => 'khaled.omar@example.com',
                'government_id' => 3,
                'is_active' => true,
                'password' => Hash::make('password1237'),
            ],
            [
                'first_name' => 'Mona',
                'father_name' => 'Adel',
                'last_name' => 'Yousef',
                'email' => 'mona.yousef@example.com',
                'government_id' => 3,
                'is_active' => true,
                'password' => Hash::make('password1238'),
            ],
        ];

        foreach ($employees as $employee) {
            Employee::create($employee);
        }
    }
}
