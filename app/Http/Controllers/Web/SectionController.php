<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Section;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class SectionController extends Controller
{
    public function index()
    {
        $classes = ClassModel::all();
        return view('master.sections.index', compact('classes'));
    }

    public function getData()
    {
        $sections = Section::with('class')->select('sections.*');

        if (request()->has('class_id') && request('class_id') != '') {
            $sections->where('class_id', request('class_id'));
        }

        return DataTables::of($sections)
            ->addColumn('class_name', function ($section) {
                return $section->class->name ?? 'N/A';
            })
            ->addColumn('actions', function ($section) {
                return '
                    <div class="flex items-center space-x-3">
                        <a href="' . route('sections.edit', $section) . '" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900 delete-btn" title="Delete" data-action="' . route('sections.destroy', $section) . '">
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
        $classes = ClassModel::all();
        return view('master.sections.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|min:1|max:50|regex:/^[a-zA-Z0-9\s\-]+$/',
            'class_id' => 'required|integer|exists:classes,id',
        ], [
            'name.required' => 'Section name is required',
            'name.min' => 'Section name must be at least 1 character',
            'name.max' => 'Section name cannot exceed 50 characters',
            'name.regex' => 'Section name can only contain letters, numbers, spaces, and hyphens',
            'class_id.required' => 'Please select a class',
            'class_id.exists' => 'Selected class does not exist',
        ]);

        Section::create([
            'name' => $request->name,
            'class_id' => $request->class_id,
        ]);

        return redirect()->route('sections.index')->with('success', 'Section created successfully');
    }

    public function edit(Section $section)
    {
        $classes = ClassModel::all();
        return view('master.sections.edit', compact('section', 'classes'));
    }

    public function update(Request $request, Section $section)
    {
        $request->validate([
            'name' => 'required|string|min:1|max:50|regex:/^[a-zA-Z0-9\s\-]+$/',
            'class_id' => 'required|integer|exists:classes,id',
        ], [
            'name.required' => 'Section name is required',
            'name.min' => 'Section name must be at least 1 character',
            'name.max' => 'Section name cannot exceed 50 characters',
            'name.regex' => 'Section name can only contain letters, numbers, spaces, and hyphens',
            'class_id.required' => 'Please select a class',
            'class_id.exists' => 'Selected class does not exist',
        ]);

        $section->update([
            'name' => $request->name,
            'class_id' => $request->class_id,
        ]);

        return redirect()->route('sections.index')->with('success', 'Section updated successfully');
    }

    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Section deleted successfully');
    }
}
