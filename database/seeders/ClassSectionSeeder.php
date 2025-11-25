<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ClassModel;
use App\Models\Section;

class ClassSectionSeeder extends Seeder
{
    public function run(): void
    {
        // Create Classes
        $classes = [
            ['name' => 'Class 1', 'numeric_value' => 1],
            ['name' => 'Class 2', 'numeric_value' => 2],
            ['name' => 'Class 3', 'numeric_value' => 3],
            ['name' => 'Class 4', 'numeric_value' => 4],
            ['name' => 'Class 5', 'numeric_value' => 5],
            ['name' => 'Class 6', 'numeric_value' => 6],
            ['name' => 'Class 7', 'numeric_value' => 7],
            ['name' => 'Class 8', 'numeric_value' => 8],
            ['name' => 'Class 9', 'numeric_value' => 9],
            ['name' => 'Class 10', 'numeric_value' => 10],
        ];

        foreach ($classes as $class) {
            ClassModel::create($class);
        }

        // Create Sections
        $sections = ['A', 'B', 'C', 'D'];
        $allClasses = ClassModel::all();

        foreach ($allClasses as $class) {
            foreach ($sections as $sectionName) {
                Section::create([
                    'name' => $sectionName,
                    'class_id' => $class->id,
                ]);
            }
        }

        $this->command->info('✅ Classes and Sections created successfully!');
    }
}
