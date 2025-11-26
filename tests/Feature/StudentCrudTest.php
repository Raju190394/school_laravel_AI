<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Student;
use App\Models\ClassModel;
use App\Models\Section;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StudentCrudTest extends TestCase
{
    // use RefreshDatabase; // Commented out to avoid wiping existing data if not desired, but recommended for tests. 
    // For this environment, I'll use DatabaseTransactions to roll back changes.
    use \Illuminate\Foundation\Testing\DatabaseTransactions;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        
        // Create Admin User
        $this->admin = User::factory()->create();
        $role = Role::firstOrCreate(['name' => 'admin']);
        $this->admin->assignRole($role);

        // Ensure roles exist for web guard
        Role::firstOrCreate(['name' => 'student', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
    }

    public function test_admin_can_create_student()
    {
        $class = ClassModel::first() ?? ClassModel::factory()->create(['name' => '10']);
        $section = Section::first() ?? Section::factory()->create(['name' => 'A', 'class_id' => $class->id]);

        $response = $this->actingAs($this->admin, 'web')
            ->post(route('students.store'), [
                'name' => 'Test Student Feature',
                'email' => 'test_feature_student@example.com',
                'father_name' => 'Test Father',
                'mother_name' => 'Test Mother',
                'gender' => 'male',
                'date_of_birth' => '2010-01-01',
                'contact_no' => '1234567890',
                'class_id' => $class->id,
                'section_id' => $section->id,
                'admission_no' => 'ADM_FEAT_001',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'email' => 'test_feature_student@example.com',
        ]);

        $studentUser = User::where('email', 'test_feature_student@example.com')->first();
        $this->assertTrue($studentUser->hasRole('student'), 'Student role was not assigned.');

        $this->assertDatabaseHas('students', [
            'user_id' => $studentUser->id,
            'admission_no' => 'ADM_FEAT_001',
        ]);
    }

    public function test_admin_can_update_student()
    {
        $class = ClassModel::first();
        $section = Section::first();
        
        // Create a student first
        $user = User::factory()->create(['name' => 'Old Name']);
        $user->assignRole('student');
        $student = Student::create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
            'admission_no' => 'ADM_UPD_001',
            'father_name' => 'Old Father',
            'mother_name' => 'Old Mother',
            'gender' => 'male',
            'date_of_birth' => '2010-01-01',
            'contact_no' => '1234567890',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin, 'web')
            ->put(route('students.update', $student), [
                'name' => 'New Name',
                'email' => $user->email,
                'father_name' => 'New Father',
                'mother_name' => 'Old Mother',
                'gender' => 'male',
                'date_of_birth' => '2010-01-01',
                'contact_no' => '1234567890',
                'class_id' => $class->id,
                'section_id' => $section->id,
                'admission_no' => 'ADM_UPD_001',
                'status' => 'active',
            ]);

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
        ]);

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'father_name' => 'New Father',
        ]);
    }

    public function test_admin_can_soft_delete_student()
    {
        $class = ClassModel::first();
        $section = Section::first();
        
        // Create a student first
        $user = User::factory()->create();
        $user->assignRole('student');
        $student = Student::create([
            'user_id' => $user->id,
            'class_id' => $class->id,
            'section_id' => $section->id,
            'admission_no' => 'ADM_DEL_001',
            'father_name' => 'Father',
            'mother_name' => 'Mother',
            'gender' => 'male',
            'date_of_birth' => '2010-01-01',
            'contact_no' => '1234567890',
            'status' => 'active',
        ]);

        $response = $this->actingAs($this->admin, 'web')
            ->delete(route('students.destroy', $student));

        $response->assertRedirect(route('students.index'));
        $response->assertSessionHas('success');

        // Verify Soft Delete (Status change)
        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'status' => 'inactive',
        ]);
        
        // Verify NOT deleted from DB
        $this->assertDatabaseHas('students', ['id' => $student->id]);
    }
}
