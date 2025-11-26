<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ClassController extends Controller
{
    public function index()
    {
        return view('master.classes.index');
    }

    public function getData()
    {
        $classes = ClassModel::withCount('sections');

        return DataTables::of($classes)
            ->addColumn('sections_count', function ($class) {
                return $class->sections_count;
            })
            ->addColumn('actions', function ($class) {
                return '
                    <div class="flex items-center space-x-3">
                        <a href="' . route('classes.edit', $class) . '" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900 delete-btn" title="Delete" data-action="' . route('classes.destroy', $class) . '">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['actions'])
            ->make(true);
    }

    public function create()
    {
        return view('master.classes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:1|max:100|unique:classes,name|regex:/^[a-zA-Z0-9\s\-]+$/',
        ], [
            'name.required' => 'Class name is required',
            'name.min' => 'Class name must be at least 1 character',
            'name.max' => 'Class name cannot exceed 100 characters',
            'name.unique' => 'This class name already exists',
            'name.regex' => 'Class name can only contain letters, numbers, spaces, and hyphens',
        ]);

        ClassModel::create([
            'name' => $request->name,
        ]);

        return redirect()->route('classes.index')->with('success', 'Class created successfully');
    }

    public function edit(ClassModel $class)
    {
        return view('master.classes.edit', compact('class'));
    }

    public function update(Request $request, ClassModel $class)
    {
        $request->validate([
            'name' => 'required|string|min:1|max:100|unique:classes,name,' . $class->id . '|regex:/^[a-zA-Z0-9\s\-]+$/',
        ], [
            'name.required' => 'Class name is required',
            'name.min' => 'Class name must be at least 1 character',
            'name.max' => 'Class name cannot exceed 100 characters',
            'name.unique' => 'This class name already exists',
            'name.regex' => 'Class name can only contain letters, numbers, spaces, and hyphens',
        ]);

        $class->update([
            'name' => $request->name,
        ]);

        return redirect()->route('classes.index')->with('success', 'Class updated successfully');
    }

    public function destroy(ClassModel $class)
    {
        // Check if class has sections
        if ($class->sections()->count() > 0) {
            return redirect()->route('classes.index')->with('error', 'Cannot delete class with existing sections');
        }

        $class->delete();
        return redirect()->route('classes.index')->with('success', 'Class deleted successfully');
    }
}
