@extends('layouts.app')

@section('title', 'View Staff')

@section('content')
<div class="flex">
    <x-sidebar />
    
    <div class="flex-1 ml-64">
        <x-topbar title="Staff Details" subtitle="View staff member information" />
        
        <div class="p-8">
            <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <h2 class="text-2xl font-semibold text-gray-900">{{ $staff->prefix }} {{ $staff->name }}</h2>
                    <div class="flex space-x-3">
                        <a href="{{ route('staff.edit', $staff) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg">
                            Edit
                        </a>
                        <a href="{{ route('staff.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-6 rounded-lg">
                            Back to List
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-3 gap-8">
                    <!-- Photo Section -->
                    <div class="col-span-1">
                        @if($staff->photo)
                            <img src="{{ asset('storage/' . $staff->photo) }}" alt="{{ $staff->name }}" class="w-full rounded-lg shadow-md">
                        @else
                            <div class="w-full h-64 bg-gray-200 rounded-lg flex items-center justify-center">
                                <span class="text-gray-400 text-4xl">No Photo</span>
                            </div>
                        @endif
                        
                        <div class="mt-4">
                            <span class="px-4 py-2 inline-flex text-sm leading-5 font-semibold rounded-full {{ $staff->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ ucfirst($staff->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Details Section -->
                    <div class="col-span-2">
                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Personal Information</h3>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-500">Full Name</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->prefix }} {{ $staff->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Father/Husband Name</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->father_or_husband_name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Gender</p>
                                <p class="text-base font-medium text-gray-900">{{ ucfirst($staff->gender) }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Contact</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->contact }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Email</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->email }}</p>
                            </div>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2 mt-6">Professional Information</h3>
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-sm text-gray-500">Position</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->position->name }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Qualification</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->qualification }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Specialization</p>
                                <p class="text-base font-medium text-gray-900">{{ $staff->specialization }}</p>
                            </div>
                            @if($staff->salary)
                            <div>
                                <p class="text-sm text-gray-500">Salary</p>
                                <p class="text-base font-medium text-gray-900">₹{{ number_format($staff->salary, 2) }}</p>
                            </div>
                            @endif
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2 mt-6">Documents</h3>
                        @if($staff->documents->count() > 0)
                            <div class="space-y-3">
                                @foreach($staff->documents as $document)
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ $document->document_name }}</p>
                                            <p class="text-xs text-gray-500">{{ ucfirst(str_replace('_', ' ', $document->document_type)) }}</p>
                                        </div>
                                        <a href="{{ asset('storage/' . $document->document_path) }}" target="_blank" class="text-blue-600 hover:text-blue-800">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                            </svg>
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-sm text-gray-500">No documents uploaded</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
