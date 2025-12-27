<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
{
    // Tạo 5 bệnh nhân mẫu
    for ($i = 1; $i <= 5; $i++) {
        \App\Models\Patient::create([
            'email' => "patient$i@gmail.com",
            'password' => bcrypt('123456'),
            'full_name' => "Bệnh Nhân $i",
            'phone_number' => '098765432'.$i,
        ]);
    }

    // Tạo 8 bác sĩ mẫu
    $specs = ['Cardiology', 'Dermatology', 'Pediatrics', 'Orthopedics', 'General'];
    for ($i = 1; $i <= 8; $i++) {
        \App\Models\Doctor::create([
            'email' => "doctor$i@gmail.com",
            'password' => bcrypt('123456'),
            'full_name' => "Bác Sĩ $i",
            'specialization' => $specs[array_rand($specs)],
            'consultation_fee' => 200000 + ($i * 10000),
            'rating' => 4.5,
        ]);
    }
}
}
