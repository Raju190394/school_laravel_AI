<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use App\Models\ClassModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Yajra\DataTables\Facades\DataTables;

class SubjectController extends Controller
{
    public function index()
    {
        $classes = ClassModel::all();
        return view('master.subjects.index', compact('classes'));
    }

    public function getData()
    {
        $subjects = Subject::with('class')->select('subjects.*');

        if (request()->has('class_id') && request('class_id') != '') {
            $subjects->where('class_id', request('class_id'));
        }

        return DataTables::of($subjects)
            ->addColumn('class_name', function ($subject) {
                return $subject->class->name ?? 'N/A';
            })
            ->addColumn('type_badge', function ($subject) {
                $colors = [
                    'theory' => 'bg-blue-100 text-blue-800',
                    'practical' => 'bg-green-100 text-green-800',
                    'both' => 'bg-purple-100 text-purple-800',
                ];
                return '<span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ' . ($colors[$subject->type] ?? 'bg-gray-100 text-gray-800') . '">' . ucfirst($subject->type) . '</span>';
            })
            ->addColumn('actions', function ($subject) {
                return '
                    <div class="flex items-center space-x-3">
                        <a href="' . route('subjects.edit', $subject) . '" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900 delete-btn" title="Delete" data-action="' . route('subjects.destroy', $subject) . '">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['type_badge', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $classes = ClassModel::all();
        return view('master.subjects.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-]+$/',
                Rule::unique('subjects')->where(function ($query) use ($request) {
                    return $query->where('class_id', $request->class_id);
                }),
            ],
            'code' => 'nullable|string|max:20|unique:subjects,code',
            'type' => 'required|in:theory,practical,both',
            'class_id' => 'required|integer|exists:classes,id',
        ], [
            'name.required' => 'Subject name is required',
            'name.min' => 'Subject name must be at least 2 characters',
            'name.regex' => 'Subject name can only contain letters, numbers, spaces, and hyphens',
            'name.unique' => 'This subject already exists for the selected class',
            'code.unique' => 'Subject code already exists',
            'type.required' => 'Subject type is required',
            'class_id.required' => 'Please select a class',
            'class_id.exists' => 'Selected class does not exist',
        ]);

        Subject::create([
            'name' => $request->name,
            'code' => $request->code,
            'type' => $request->type,
            'class_id' => $request->class_id,
        ]);

        return redirect()->route('subjects.index')->with('success', 'Subject created successfully');
    }

    public function edit(Subject $subject)
    {
        $classes = ClassModel::all();
        return view('master.subjects.edit', compact('subject', 'classes'));
    }

    public function update(Request $request, Subject $subject)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'min:2',
                'max:100',
                'regex:/^[a-zA-Z0-9\s\-]+$/',
                Rule::unique('subjects')->where(function ($query) use ($request) {
                    return $query->where('class_id', $request->class_id);
                })->ignore($subject->id),
            ],
            'code' => 'nullable|string|max:20|unique:subjects,code,' . $subject->id,
            'type' => 'required|in:theory,practical,both',
            'class_id' => 'required|integer|exists:classes,id',
        ], [
            'name.required' => 'Subject name is required',
            'name.min' => 'Subject name must be at least 2 characters',
            'name.regex' => 'Subject name can only contain letters, numbers, spaces, and hyphens',
            'name.unique' => 'This subject already exists for the selected class',
            'code.unique' => 'Subject code already exists',
            'type.required' => 'Subject type is required',
            'class_id.required' => 'Please select a class',
            'class_id.exists' => 'Selected class does not exist',
        ]);

        $subject->update([
            'name' => $request->name,
            'code' => $request->code,
            'type' => $request->type,
            'class_id' => $request->class_id,
        ]);

        return redirect()->route('subjects.index')->with('success', 'Subject updated successfully');
    }

    public function destroy(Subject $subject)
    {
        $subject->delete();
        return redirect()->route('subjects.index')->with('success', 'Subject deleted successfully');
    }
}
