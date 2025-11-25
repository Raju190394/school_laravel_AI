<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class StudentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create roles for api guard
        \Spatie\Permission\Models\Role::create(['name' => 'admin', 'guard_name' => 'api']);
        \Spatie\Permission\Models\Role::create(['name' => 'student', 'guard_name' => 'api']);
    }

    public function test_admin_can_create_student()
    {
        $admin = \App\Models\User::factory()->create();
        $role = \Spatie\Permission\Models\Role::where('name', 'admin')->where('guard_name', 'api')->first();
        $admin->assignRole($role);

        $class = \App\Models\ClassModel::create(['name' => 'Class 1']);
        $section = \App\Models\Section::create(['name' => 'A', 'class_id' => $class->id]);

        $response = $this->actingAs($admin, 'api')->postJson('/api/students', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password',
            'admission_no' => 'ADM001',
            'class_id' => $class->id,
            'section_id' => $section->id,
            'status' => 'active',
        ]);

        $response->assertStatus(201)
                 ->assertJsonStructure(['data' => ['id', 'name', 'admission_no']]);
                 
        $this->assertDatabaseHas('students', ['admission_no' => 'ADM001']);
        $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
    }
}
