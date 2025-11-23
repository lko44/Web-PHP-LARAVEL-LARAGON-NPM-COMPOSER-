<?php

namespace Database\Seeders;

use App\Models\Classroom;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $classrooms = Classroom::factory(4)->create();

        Student::factory(20)->make()->each(function ($student) use ($classrooms) {
            $student->classroom_id = $classrooms->random()->id;
            $student->save();
        });

        User::factory()->create([
            'name' => 'Admin',
            'email' => 'Default@gmail.com',
        ]);
    }
}
