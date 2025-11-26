<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\User;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class StudentWebController extends Controller
{
    public function index()
    {
        $classes = \App\Models\ClassModel::all();
        $sections = \App\Models\Section::all();
        return view('students.index', compact('classes', 'sections'));
    }

    public function getData()
    {
        $students = Student::with(['user', 'class', 'section'])
            ->leftJoin('users', 'students.user_id', '=', 'users.id')
            ->select('students.*', 'users.name as user_name', 'users.email as user_email');

        if (request()->has('class_id') && request('class_id') != '') {
            $students->where('class_id', request('class_id'));
        }

        if (request()->has('section_id') && request('section_id') != '') {
            $students->where('section_id', request('section_id'));
        }

        if (request()->has('status') && request('status') != '') {
            $students->where('status', request('status'));
        }

        return DataTables::of($students)
            ->addColumn('name', function ($student) {
                return $student->user->name ?? 'N/A';
            })
            ->addColumn('email', function ($student) {
                return $student->user->email ?? 'N/A';
            })
            ->addColumn('class_name', function ($student) {
                return $student->class->name ?? 'N/A';
            })
            ->addColumn('section_name', function ($student) {
                return $student->section->name ?? 'N/A';
            })
            ->addColumn('status_badge', function ($student) {
                $class = $student->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $class . '">' . ucfirst($student->status) . '</span>';
            })
            ->addColumn('actions', function ($student) {
                return '
                    <div class="flex items-center space-x-3">
                        <a href="' . route('students.edit', $student) . '" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900 delete-btn" title="Delete" data-action="' . route('students.destroy', $student) . '">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                ';
            })
            ->filterColumn('name', function($query, $keyword) {
                $query->where('users.name', 'like', "%{$keyword}%");
            })
            ->filterColumn('email', function($query, $keyword) {
                $query->where('users.email', 'like', "%{$keyword}%");
            })
            ->orderColumn('name', function ($query, $order) {
                $query->orderBy('users.name', $order);
            })
            ->orderColumn('email', function ($query, $order) {
                $query->orderBy('users.email', $order);
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $classes = \App\Models\ClassModel::all();
        $sections = \App\Models\Section::all();
        return view('students.create', compact('classes', 'sections'));
    }

    public function store(StoreStudentRequest $request)
    {
        \Illuminate\Support\Facades\Log::info('Student Store Initiated', $request->all());
        DB::beginTransaction();
        try {
            // Auto-generate password: Abc@YYYY (birth year)
            $birthYear = date('Y', strtotime($request->date_of_birth));
            $password = 'Abc@' . $birthYear;

            \Illuminate\Support\Facades\Log::info('Creating User');
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($password),
            ]);
            \Illuminate\Support\Facades\Log::info('User Created', ['id' => $user->id]);

            // Assign student role
            $roleModel = \Spatie\Permission\Models\Role::where('name', 'student')->first();
            if ($roleModel) {
                $user->assignRole($roleModel);
                \Illuminate\Support\Facades\Log::info('Role Assigned');
            } else {
                \Illuminate\Support\Facades\Log::warning('Student Role Not Found');
            }

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('students', 'public');
            }

            // Get class and section for auto-generation
            $class = \App\Models\ClassModel::find($request->class_id);
            $section = \App\Models\Section::find($request->section_id);

            if (!$class || !$section) {
                throw new \Exception('Invalid class or section selected.');
            }

            \Illuminate\Support\Facades\Log::info('Creating Student Record');
            // Create student to get ID for enrollment number
            $student = Student::create([
                'user_id' => $user->id,
                'admission_no' => $request->admission_no,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'father_name' => $request->father_name,
                'mother_name' => $request->mother_name,
                'gender' => $request->gender,
                'contact_no' => $request->contact_no,
                'photo' => $photoPath,
                'date_of_birth' => $request->date_of_birth,
                'session' => date('Y') . '-' . (date('Y') + 1),
                'status' => $request->status ?? 'active',
                'roll_no' => null, // Will set after
                'enrollment_no' => null, // Will set after
            ]);
            \Illuminate\Support\Facades\Log::info('Student Record Created', ['id' => $student->id]);

            // Auto-generate roll_no: YYYYClassID (e.g., 2025101)
            $currentYear = date('Y');
            $rollNo = $currentYear . str_pad($request->class_id, 3, '0', STR_PAD_LEFT);

            // Auto-generate enrollment_no: YYYY/YY/Class/Section/ID (e.g., 2025/26/10A/1)
            $nextYear = substr($currentYear + 1, -2);
            $enrollmentNo = $currentYear . '/' . $nextYear . '/' . $class->name . $section->name . '/' . $student->id;

            // Update student with generated values
            $student->update([
                'roll_no' => $rollNo,
                'enrollment_no' => $enrollmentNo,
            ]);

            DB::commit();
            \Illuminate\Support\Facades\Log::info('Transaction Committed');
            return redirect()->route('students.index')->with('success', 'Student created successfully! Password: ' . $password);
        } catch (\Exception $e) {
            DB::rollBack();
            \Illuminate\Support\Facades\Log::error('Student Store Failed: ' . $e->getMessage());
            return back()->withErrors(['error' => 'Failed to create student: ' . $e->getMessage()])->withInput();
        }
    }

    public function edit(Student $student)
    {
        $classes = \App\Models\ClassModel::all();
        $sections = \App\Models\Section::all();
        return view('students.edit', compact('student', 'classes', 'sections'));
    }

    public function update(UpdateStudentRequest $request, Student $student)
    {
        DB::beginTransaction();
        try {
            $student->user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $student->user->update(['password' => Hash::make($request->password)]);
            }

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($student->photo && \Illuminate\Support\Facades\Storage::disk('public')->exists($student->photo)) {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($student->photo);
                }
                $photoPath = $request->file('photo')->store('students', 'public');
                $student->photo = $photoPath;
            }

            $student->update([
                'admission_no' => $request->admission_no,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'father_name' => $request->father_name,
                'mother_name' => $request->mother_name,
                'gender' => $request->gender,
                'contact_no' => $request->contact_no,
                'date_of_birth' => $request->date_of_birth,
                'status' => $request->status ?? 'active',
                'photo' => $student->photo, // Ensure photo is updated if changed
            ]);

            DB::commit();
            return redirect()->route('students.index')->with('success', 'Student updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update student: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Student $student)
    {
        $student->update(['status' => 'inactive']);
        return redirect()->route('students.index')->with('success', 'Student deactivated successfully');
    }
}
