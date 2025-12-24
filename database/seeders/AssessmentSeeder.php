<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assessment;

class AssessmentSeeder extends Seeder
{
    public function run(): void
    {
        Assessment::create([
            'name' => 'General Skill Assessment',
            'total_marks' => 30,        // 30 questions = 30 marks
            'duration_minutes' => 1,   // 30 minutes
        ]);

        Assessment::create([
            'name' => 'Backend Development Assessment',
            'total_marks' => 30,
            'duration_minutes' => 45,
        ]);

        Assessment::create([
            'name' => 'Laravel Fundamentals Assessment',
            'total_marks' => 30,
            'duration_minutes' => 40,
        ]);
    }
}
