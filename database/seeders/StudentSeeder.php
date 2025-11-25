<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            ['name' => 'Alice Johnson', 'email' => 'alice.johnson@school.com', 'admission_no' => 'STU001'],
            ['name' => 'Bob Smith', 'email' => 'bob.smith@school.com', 'admission_no' => 'STU002'],
            ['name' => 'Charlie Brown', 'email' => 'charlie.brown@school.com', 'admission_no' => 'STU003'],
            ['name' => 'Diana Prince', 'email' => 'diana.prince@school.com', 'admission_no' => 'STU004'],
            ['name' => 'Ethan Hunt', 'email' => 'ethan.hunt@school.com', 'admission_no' => 'STU005'],
            ['name' => 'Fiona Gallagher', 'email' => 'fiona.gallagher@school.com', 'admission_no' => 'STU006'],
            ['name' => 'George Wilson', 'email' => 'george.wilson@school.com', 'admission_no' => 'STU007'],
            ['name' => 'Hannah Montana', 'email' => 'hannah.montana@school.com', 'admission_no' => 'STU008'],
            ['name' => 'Ian Malcolm', 'email' => 'ian.malcolm@school.com', 'admission_no' => 'STU009'],
            ['name' => 'Jessica Jones', 'email' => 'jessica.jones@school.com', 'admission_no' => 'STU010'],
            ['name' => 'Kevin Hart', 'email' => 'kevin.hart@school.com', 'admission_no' => 'STU011'],
            ['name' => 'Laura Palmer', 'email' => 'laura.palmer@school.com', 'admission_no' => 'STU012'],
            ['name' => 'Michael Scott', 'email' => 'michael.scott@school.com', 'admission_no' => 'STU013'],
            ['name' => 'Nina Williams', 'email' => 'nina.williams@school.com', 'admission_no' => 'STU014'],
            ['name' => 'Oliver Queen', 'email' => 'oliver.queen@school.com', 'admission_no' => 'STU015'],
        ];

        $classes = ClassModel::all();
        $sections = Section::all();
        $roleModel = \Spatie\Permission\Models\Role::where('name', 'student')
            ->where('guard_name', 'api')->first();

        foreach ($students as $studentData) {
            $user = User::create([
                'name' => $studentData['name'],
                'email' => $studentData['email'],
                'password' => Hash::make('password123'),
            ]);

            if ($roleModel) {
                $user->assignRole($roleModel);
            }

            Student::create([
                'user_id' => $user->id,
                'admission_no' => $studentData['admission_no'],
                'class_id' => $classes->random()->id,
                'section_id' => $sections->random()->id,
                'status' => 'active',
            ]);
        }

        $this->command->info('✅ 15 sample students created successfully!');
    }
}
