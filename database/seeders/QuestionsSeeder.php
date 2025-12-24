<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Assessment;
use App\Models\Question;

class QuestionsSeeder extends Seeder
{
    public function run(): void
    {
        $assessment = Assessment::first();

        if (!$assessment) {
            return;
        }

        $questions = [
            [
                'question' => 'Which language is Laravel built on?',
                'option_a' => 'PHP',
                'option_b' => 'Python',
                'option_c' => 'Java',
                'option_d' => 'C#',
                'correct_option' => 'a'
            ],
            [
                'question' => 'What does MVC stand for?',
                'option_a' => 'Model View Controller',
                'option_b' => 'Main View Controller',
                'option_c' => 'Model View Connection',
                'option_d' => 'Module View Control',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which of these is a relational database?',
                'option_a' => 'MongoDB',
                'option_b' => 'MySQL',
                'option_c' => 'Redis',
                'option_d' => 'Elasticsearch',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which command creates a new Laravel project?',
                'option_a' => 'laravel new project',
                'option_b' => 'php artisan make:project',
                'option_c' => 'composer create-project',
                'option_d' => 'npm create laravel',
                'correct_option' => 'c'
            ],
            [
                'question' => 'Which file contains database configuration in Laravel?',
                'option_a' => '.env',
                'option_b' => 'config/app.php',
                'option_c' => 'routes/web.php',
                'option_d' => 'database.php',
                'correct_option' => 'a'
            ],
            [
                'question' => 'What command runs database migrations?',
                'option_a' => 'php artisan migrate',
                'option_b' => 'php artisan db:run',
                'option_c' => 'php migrate',
                'option_d' => 'composer migrate',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which folder contains Laravel controllers?',
                'option_a' => 'app/Models',
                'option_b' => 'app/Http/Controllers',
                'option_c' => 'resources/views',
                'option_d' => 'routes',
                'correct_option' => 'b'
            ],
            [
                'question' => 'What is Blade in Laravel?',
                'option_a' => 'ORM',
                'option_b' => 'Template Engine',
                'option_c' => 'Database Tool',
                'option_d' => 'Middleware',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which command creates a controller?',
                'option_a' => 'php artisan controller:make',
                'option_b' => 'php artisan make:controller',
                'option_c' => 'php artisan new controller',
                'option_d' => 'php make controller',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which HTTP method is used to update data?',
                'option_a' => 'GET',
                'option_b' => 'POST',
                'option_c' => 'PUT',
                'option_d' => 'HEAD',
                'correct_option' => 'c'
            ],
            [
                'question' => 'What does ORM stand for?',
                'option_a' => 'Object Relational Mapping',
                'option_b' => 'Object Request Model',
                'option_c' => 'Online Resource Manager',
                'option_d' => 'Object Routing Method',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which ORM does Laravel use?',
                'option_a' => 'Doctrine',
                'option_b' => 'Hibernate',
                'option_c' => 'Eloquent',
                'option_d' => 'ActiveRecord',
                'correct_option' => 'c'
            ],
            [
                'question' => 'Which file defines web routes?',
                'option_a' => 'routes/api.php',
                'option_b' => 'routes/web.php',
                'option_c' => 'routes/console.php',
                'option_d' => 'app/routes.php',
                'correct_option' => 'b'
            ],
            [
                'question' => 'What command clears Laravel cache?',
                'option_a' => 'php artisan cache:clear',
                'option_b' => 'php artisan clear',
                'option_c' => 'php artisan optimize',
                'option_d' => 'php artisan clean',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which keyword is used to define a class in PHP?',
                'option_a' => 'define',
                'option_b' => 'class',
                'option_c' => 'function',
                'option_d' => 'object',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which symbol is used to access object properties in PHP?',
                'option_a' => '.',
                'option_b' => '::',
                'option_c' => '->',
                'option_d' => '=>',
                'correct_option' => 'c'
            ],
            [
                'question' => 'Which PHP function outputs text?',
                'option_a' => 'print()',
                'option_b' => 'echo',
                'option_c' => 'write()',
                'option_d' => 'output()',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which HTTP status code means success?',
                'option_a' => '404',
                'option_b' => '500',
                'option_c' => '200',
                'option_d' => '301',
                'correct_option' => 'c'
            ],
            [
                'question' => 'What does CSRF stand for?',
                'option_a' => 'Cross Site Request Forgery',
                'option_b' => 'Client Server Response Form',
                'option_c' => 'Cross Server Request File',
                'option_d' => 'Client Side Request Form',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which Laravel feature protects against CSRF?',
                'option_a' => 'Middleware',
                'option_b' => 'Blade',
                'option_c' => 'CSRF Token',
                'option_d' => 'Validation',
                'correct_option' => 'c'
            ],
            [
                'question' => 'Which folder contains Blade views?',
                'option_a' => 'resources/views',
                'option_b' => 'app/views',
                'option_c' => 'public/views',
                'option_d' => 'storage/views',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which method retrieves all records in Eloquent?',
                'option_a' => 'get()',
                'option_b' => 'fetch()',
                'option_c' => 'all()',
                'option_d' => 'select()',
                'correct_option' => 'c'
            ],
            [
                'question' => 'Which Artisan command creates a model?',
                'option_a' => 'php artisan make:model',
                'option_b' => 'php artisan create:model',
                'option_c' => 'php artisan new:model',
                'option_d' => 'php artisan model',
                'correct_option' => 'a'
            ],
            [
                'question' => 'What does REST stand for?',
                'option_a' => 'Remote Execution Service Tool',
                'option_b' => 'Representational State Transfer',
                'option_c' => 'Relational State Transfer',
                'option_d' => 'Resource State Transaction',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which HTTP method is used to delete data?',
                'option_a' => 'POST',
                'option_b' => 'PUT',
                'option_c' => 'PATCH',
                'option_d' => 'DELETE',
                'correct_option' => 'd'
            ],
            [
                'question' => 'Which PHP superglobal holds form data?',
                'option_a' => '$_GET',
                'option_b' => '$_POST',
                'option_c' => '$_REQUEST',
                'option_d' => 'All of the above',
                'correct_option' => 'd'
            ],
            [
                'question' => 'Which Laravel command starts the development server?',
                'option_a' => 'php artisan serve',
                'option_b' => 'php artisan start',
                'option_c' => 'php run server',
                'option_d' => 'composer serve',
                'correct_option' => 'a'
            ],
            [
                'question' => 'Which database key uniquely identifies a record?',
                'option_a' => 'Foreign Key',
                'option_b' => 'Primary Key',
                'option_c' => 'Composite Key',
                'option_d' => 'Index',
                'correct_option' => 'b'
            ],
            [
                'question' => 'Which function counts array elements in PHP?',
                'option_a' => 'length()',
                'option_b' => 'size()',
                'option_c' => 'count()',
                'option_d' => 'total()',
                'correct_option' => 'c'
            ],
        ];

        foreach ($questions as $q) {
            Question::create([
                'assessment_id' => $assessment->id,
                'question' => $q['question'],
                'option_a' => $q['option_a'],
                'option_b' => $q['option_b'],
                'option_c' => $q['option_c'],
                'option_d' => $q['option_d'],
                'correct_option' => $q['correct_option'],
            ]);
        }
    }
}
