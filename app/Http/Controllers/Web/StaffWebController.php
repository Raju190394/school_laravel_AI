<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Staff;
use App\Models\User;
use App\Models\Position;
use App\Models\StaffDocument;
use App\Http\Requests\StoreStaffRequest;
use App\Http\Requests\UpdateStaffRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class StaffWebController extends Controller
{
    public function index()
    {
        $positions = Position::all();
        return view('staff.index', compact('positions'));
    }

    public function getData()
    {
        $staff = Staff::with(['user', 'position'])
            ->leftJoin('users', 'staff.user_id', '=', 'users.id')
            ->select('staff.*', 'users.name as user_name', 'users.email as user_email');

        if (request()->has('position_id') && request('position_id') != '') {
            $staff->where('position_id', request('position_id'));
        }

        if (request()->has('status') && request('status') != '') {
            $staff->where('status', request('status'));
        }

        return DataTables::of($staff)
            ->addColumn('position_name', function ($staff) {
                return $staff->position->name ?? 'N/A';
            })
            ->addColumn('full_name', function ($staff) {
                return $staff->prefix . ' ' . $staff->name;
            })
            ->addColumn('status_badge', function ($staff) {
                $class = $staff->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800';
                return '<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full ' . $class . '">' . ucfirst($staff->status) . '</span>';
            })
            ->addColumn('actions', function ($staff) {
                return '
                    <div class="flex items-center space-x-3">
                        <a href="' . route('staff.show', $staff) . '" class="text-green-600 hover:text-green-900" title="View">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </a>
                        <a href="' . route('staff.edit', $staff) . '" class="text-blue-600 hover:text-blue-900" title="Edit">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </a>
                        <button type="button" class="text-red-600 hover:text-red-900 delete-btn" title="Delete" data-action="' . route('staff.destroy', $staff) . '">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                            </svg>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['status_badge', 'actions'])
            ->make(true);
    }

    public function create()
    {
        $positions = Position::all();
        return view('staff.create', compact('positions'));
    }

    public function store(StoreStaffRequest $request)
    {
        DB::beginTransaction();
        try {
            // Auto-generate password: Staff@YYYY (current year)
            $currentYear = date('Y');
            $password = 'Staff@' . $currentYear;

            // Create user
            $user = User::create([
                'name' => $request->prefix . ' ' . $request->name,
                'email' => $request->email,
                'password' => Hash::make($password),
            ]);

            // Assign staff role
            $roleModel = \Spatie\Permission\Models\Role::where('name', 'staff')->first();
            if ($roleModel) {
                $user->assignRole($roleModel);
            }

            // Handle photo upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('staff/photos', 'public');
            }

            // Create staff record
            $staff = Staff::create([
                'user_id' => $user->id,
                'prefix' => $request->prefix,
                'name' => $request->name,
                'father_or_husband_name' => $request->father_or_husband_name,
                'gender' => $request->gender,
                'contact' => $request->contact,
                'email' => $request->email,
                'qualification' => $request->qualification,
                'specialization' => $request->specialization,
                'photo' => $photoPath,
                'position_id' => $request->position_id,
                'salary' => $request->salary,
                'status' => 'active',
            ]);

            // Handle multiple document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $document) {
                    $documentPath = $document->store('staff/documents', 'public');
                    $documentType = $request->document_types[$index] ?? 'other';
                    
                    StaffDocument::create([
                        'staff_id' => $staff->id,
                        'document_type' => $documentType,
                        'document_name' => $document->getClientOriginalName(),
                        'document_path' => $documentPath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('staff.index')->with('success', 'Staff member created successfully! Password: ' . $password);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to create staff member: ' . $e->getMessage()])->withInput();
        }
    }

    public function show(Staff $staff)
    {
        $staff->load(['user', 'position', 'documents']);
        return view('staff.show', compact('staff'));
    }

    public function edit(Staff $staff)
    {
        $positions = Position::all();
        return view('staff.edit', compact('staff', 'positions'));
    }

    public function update(UpdateStaffRequest $request, Staff $staff)
    {
        DB::beginTransaction();
        try {
            // Update user
            $staff->user->update([
                'name' => $request->prefix . ' ' . $request->name,
                'email' => $request->email,
            ]);

            // Handle photo upload
            if ($request->hasFile('photo')) {
                // Delete old photo if exists
                if ($staff->photo && Storage::disk('public')->exists($staff->photo)) {
                    Storage::disk('public')->delete($staff->photo);
                }
                $photoPath = $request->file('photo')->store('staff/photos', 'public');
                $staff->photo = $photoPath;
            }

            // Update staff record
            $staff->update([
                'prefix' => $request->prefix,
                'name' => $request->name,
                'father_or_husband_name' => $request->father_or_husband_name,
                'gender' => $request->gender,
                'contact' => $request->contact,
                'email' => $request->email,
                'qualification' => $request->qualification,
                'specialization' => $request->specialization,
                'photo' => $staff->photo,
                'position_id' => $request->position_id,
                'salary' => $request->salary,
                'status' => $request->status ?? 'active',
            ]);

            // Handle new document uploads
            if ($request->hasFile('documents')) {
                foreach ($request->file('documents') as $index => $document) {
                    $documentPath = $document->store('staff/documents', 'public');
                    $documentType = $request->document_types[$index] ?? 'other';
                    
                    StaffDocument::create([
                        'staff_id' => $staff->id,
                        'document_type' => $documentType,
                        'document_name' => $document->getClientOriginalName(),
                        'document_path' => $documentPath,
                    ]);
                }
            }

            DB::commit();
            return redirect()->route('staff.index')->with('success', 'Staff member updated successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->withErrors(['error' => 'Failed to update staff member: ' . $e->getMessage()])->withInput();
        }
    }

    public function destroy(Staff $staff)
    {
        // Soft delete by updating status
        $staff->update(['status' => 'inactive']);
        return redirect()->route('staff.index')->with('success', 'Staff member deactivated successfully');
    }
}
