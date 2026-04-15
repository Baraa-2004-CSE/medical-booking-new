<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // مستخدمين
        DB::table('users')->insert([
            ['name' => 'أحمد محمد', 'email' => 'ahmed@example.com', 'password' => Hash::make('12345678'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'سارة علي', 'email' => 'sara@example.com', 'password' => Hash::make('12345678'), 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'نور حسين', 'email' => 'nour@example.com', 'password' => Hash::make('12345678'), 'created_at' => now(), 'updated_at' => now()],
        ]);

        // أطباء
        DB::table('doctors')->insert([
            ['full_name' => 'د. خالد عبدالله', 'specialization' => 'أسنان', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'د. ليلى محمود', 'specialization' => 'جلدية', 'created_at' => now(), 'updated_at' => now()],
            ['full_name' => 'د. عمر رشيد', 'specialization' => 'باطنية', 'created_at' => now(), 'updated_at' => now()],
        ]);

        // خدمات
        DB::table('services')->insert([
            ['service_name' => 'كشف عام', 'description' => 'فحص طبي عام', 'price' => 100, 'duration' => 30, 'created_at' => now(), 'updated_at' => now()],
            ['service_name' => 'خلع ضرس', 'description' => 'خلع ضرس بسيط', 'price' => 250, 'duration' => 45, 'created_at' => now(), 'updated_at' => now()],
            ['service_name' => 'تنظيف بشرة', 'description' => 'جلسة تنظيف عميق', 'price' => 150, 'duration' => 60, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
