<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assessment;
use App\Models\Skill;

class AssessmentSkillSeeder extends Seeder
{
    public function run(): void
    {
        $assessment = Assessment::create([
            'name' => 'General Skill Assessment'
        ]);

        $skills = [
            'PHP', 'Laravel', 'MySQL', 'JavaScript', 'HTML', 'CSS', 'Git', 'REST API', 'OOP'
        ];

        foreach ($skills as $skill) {
            Skill::create([
                'assessment_id' => $assessment->id,
                'skill_name' => $skill
            ]);
        }
    }
}
