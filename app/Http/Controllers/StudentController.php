<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Student;
use App\Models\User;
use App\Http\Requests\StoreStudentRequest;
use App\Http\Requests\UpdateStudentRequest;
use App\Http\Resources\StudentResource;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $students = Student::with(['user', 'class', 'section'])->paginate(10);
        return StudentResource::collection($students);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStudentRequest $request)
    {
        return DB::transaction(function () use ($request) {
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
            ]);
            $user->assignRole('student');

            $student = Student::create([
                'user_id' => $user->id,
                'admission_no' => $request->admission_no,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'status' => $request->status ?? 'active',
            ]);

            return new StudentResource($student->load(['user', 'class', 'section']));
        });
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $student = Student::with(['user', 'class', 'section'])->findOrFail($id);
        return new StudentResource($student);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStudentRequest $request, string $id)
    {
        $student = Student::findOrFail($id);

        return DB::transaction(function () use ($request, $student) {
            $userData = [
                'name' => $request->name,
                'email' => $request->email,
            ];
            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }
            // Filter out nulls if using patch, but request validation handles required/sometimes
            // Actually array_filter might be needed if we only want to update present fields
            // But 'sometimes' validation implies they might be missing.
            // If missing in request, $request->name might be null? No, Laravel request accessors return null if missing.
            // So we should check if they are present.
            
            $user = $student->user;
            if ($request->has('name')) $user->name = $request->name;
            if ($request->has('email')) $user->email = $request->email;
            if ($request->filled('password')) $user->password = Hash::make($request->password);
            $user->save();

            $student->update($request->only(['admission_no', 'class_id', 'section_id', 'status']));

            return new StudentResource($student->load(['user', 'class', 'section']));
        });
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);
        $student->user->delete(); // Cascades to student
        return response()->json(['message' => 'Student deleted successfully']);
    }
}
