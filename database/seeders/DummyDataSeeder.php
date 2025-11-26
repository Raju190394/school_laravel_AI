<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create roles (web guard)
        $adminRole = Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        $studentRole = Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);

        // Create admin user
        $admin = User::firstOrCreate(
            ['email' => 'debug_admin@example.com'],
            [
                'name' => 'Debug Admin',
                'password' => Hash::make('password'),
            ]
        );
        $admin->assignRole($adminRole);

        // Create classes
        $classes = [];
        for ($i = 1; $i <= 3; $i++) {
            $classes[$i] = ClassModel::firstOrCreate(['name' => "Class $i"]);
        }

        // Create sections (A and B) for each class
        $sections = [];
        foreach ($classes as $class) {
            $sections[$class->id]['A'] = Section::firstOrCreate([
                'name' => 'A',
                'class_id' => $class->id,
            ]);
            $sections[$class->id]['B'] = Section::firstOrCreate([
                'name' => 'B',
                'class_id' => $class->id,
            ]);
        }

        // Create dummy students (5 total)
        for ($i = 1; $i <= 5; $i++) {
            $class = $classes[($i % 3) + 1];
            $sectionKey = ($i % 2) === 0 ? 'B' : 'A';
            $section = $sections[$class->id][$sectionKey];

            // Create user for student
            $user = User::create([
                'name' => "Student $i",
                'email' => "student{$i}@example.com",
                'password' => Hash::make('password'),
            ]);
            $user->assignRole($studentRole);

            // Create student record (status active by default)
            $student = Student::create([
                'user_id' => $user->id,
                'admission_no' => 'ADM' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'class_id' => $class->id,
                'section_id' => $section->id,
                'father_name' => "Father $i",
                'mother_name' => "Mother $i",
                'gender' => 'male',
                'contact_no' => '12345678' . $i,
                'date_of_birth' => '2005-01-01',
                'status' => 'active',
                'photo' => null,
                'roll_no' => null,
                'enrollment_no' => null,
            ]);

            // Generate unique roll_no and enrollment_no using student ID
            $currentYear = date('Y');
            $rollNo = $currentYear . str_pad($student->id, 5, '0', STR_PAD_LEFT);
            $nextYear = substr($currentYear + 1, -2);
            $enrollmentNo = $currentYear . '/' . $nextYear . '/' . $class->name . $section->name . '/' . $student->id;
            $student->update([
                'roll_no' => $rollNo,
                'enrollment_no' => $enrollmentNo,
            ]);
        }
    }
}
