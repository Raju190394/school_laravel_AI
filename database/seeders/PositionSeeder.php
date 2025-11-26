<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Position;

class PositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $positions = [
            ['name' => 'Teacher', 'description' => 'Teaching staff member'],
            ['name' => 'Principal', 'description' => 'School principal'],
            ['name' => 'Vice Principal', 'description' => 'Assistant to principal'],
            ['name' => 'Driver', 'description' => 'School bus driver'],
            ['name' => 'Librarian', 'description' => 'Library staff'],
            ['name' => 'Lab Assistant', 'description' => 'Laboratory assistant'],
            ['name' => 'Accountant', 'description' => 'Finance and accounts'],
            ['name' => 'Clerk', 'description' => 'Administrative clerk'],
            ['name' => 'Peon', 'description' => 'Support staff'],
            ['name' => 'Security Guard', 'description' => 'Security personnel'],
        ];

        foreach ($positions as $position) {
            Position::firstOrCreate(
                ['name' => $position['name']],
                ['description' => $position['description']]
            );
        }
    }
}
