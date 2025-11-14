<?php

namespace Database\Seeders;

use App\Models\Government;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GovernmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Government::query()->create([
            'name' => 'وزارة الداخلية',
            'contact_email' => 'info@moigov.com',
            'description' => 'مسؤولة عن إدارة الأمن الداخلي وشؤون المواطنين.',
            'governorate' => 'دمشق',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Government::query()->create([
            'name' => 'وزارة الصحة',
            'contact_email' => 'contact@moh.gov',
            'description' => 'متابعة شؤون الصحة العامة والمشافي.',
            'governorate' => 'ريف دمشق',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Government::query()->create([
            'name' => 'وزارة التربية',
            'contact_email' => 'support@moe.gov',
            'description' => 'متابعة قضايا التعليم والمدارس.',
            'governorate' => 'حمص',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Government::query()->create([
            'name' => 'وزارة الكهرباء',
            'contact_email' => 'service@power.gov',
            'description' => 'متابعة شؤون الكهرباء والطاقة.',
            'governorate' => 'حلب',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        Government::query()->create([
            'name' => 'وزارة النقل',
            'contact_email' => 'info@transport.gov',
            'description' => 'تشرف على المواصلات والنقل العام.',
            'governorate' => 'اللاذقية',
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
