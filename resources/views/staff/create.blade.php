@extends('layouts.app')

@section('title', 'Add Staff')

@section('content')
<div class="flex">
    <x-sidebar />
    
    <div class="flex-1 ml-64">
        <x-topbar title="Add Staff" subtitle="Create a new staff member record" />
        
        <div class="p-8">
            <div class="w-full">
                <div class="bg-white rounded-xl shadow-sm p-8 border border-gray-200">
                    @if($errors->any())
                        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg mb-6">
                            <ul class="list-disc list-inside text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('staff.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6" autocomplete="off">
                        @csrf
                        
                        <div class="grid grid-cols-3 gap-6">
                            <div class="col-span-3">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2">Personal Information</h3>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Prefix *</label>
                                <select name="prefix" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Prefix</option>
                                    <option value="Mr." {{ old('prefix') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                                    <option value="Dr." {{ old('prefix') == 'Dr.' ? 'selected' : '' }}>Dr.</option>
                                    <option value="Miss" {{ old('prefix') == 'Miss' ? 'selected' : '' }}>Miss</option>
                                    <option value="Mrs." {{ old('prefix') == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                                    <option value="Prof." {{ old('prefix') == 'Prof.' ? 'selected' : '' }}>Prof.</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Name *</label>
                                <input type="text" name="name" value="{{ old('name') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Father/Husband Name *</label>
                                <input type="text" name="father_or_husband_name" value="{{ old('father_or_husband_name') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Gender *</label>
                                <select name="gender" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Gender</option>
                                    <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                    <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                    <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Contact *</label>
                                <input type="text" name="contact" value="{{ old('contact') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
                                <input type="email" name="email" value="{{ old('email') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="col-span-3">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2 mt-4">Professional Information</h3>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Qualification *</label>
                                <input type="text" name="qualification" value="{{ old('qualification') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Specialization *</label>
                                <input type="text" name="specialization" value="{{ old('specialization') }}" required
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Position *</label>
                                <select name="position_id" required class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">Select Position</option>
                                    @foreach($positions as $position)
                                        <option value="{{ $position->id }}" {{ old('position_id') == $position->id ? 'selected' : '' }}>
                                            {{ $position->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Salary (Optional)</label>
                                <input type="number" name="salary" value="{{ old('salary') }}" step="0.01" min="0"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Photo</label>
                                <input type="file" name="photo" accept="image/*"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </div>
                            
                            <div class="col-span-3">
                                <h3 class="text-lg font-semibold text-gray-900 mb-4 border-b pb-2 mt-4">Documents Upload</h3>
                                <p class="text-sm text-gray-600 mb-4">Upload multiple documents (Marksheets, Adhar Card, Experience Letters, Certificates)</p>
                            </div>
                            
                            <div class="col-span-3" id="documents-container">
                                <div class="document-row grid grid-cols-3 gap-4 mb-4">
                                    <div class="col-span-1">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Document Type</label>
                                        <select name="document_types[]" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                            <option value="">Select Type</option>
                                            <option value="marksheet">Marksheet</option>
                                            <option value="adhar_card">Adhar Card</option>
                                            <option value="experience_letter">Experience Letter</option>
                                            <option value="certificate">Certificate</option>
                                            <option value="other">Other</option>
                                        </select>
                                    </div>
                                    <div class="col-span-2">
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Document File</label>
                                        <input type="file" name="documents[]" class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-span-3">
                                <button type="button" id="add-document" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded-lg smooth-transition">
                                    + Add Another Document
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex justify-end space-x-4 pt-6 border-t">
                            <a href="{{ route('staff.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-semibold py-2 px-6 rounded-lg smooth-transition text-center">
                                Cancel
                            </a>
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-6 rounded-lg smooth-transition">
                                Add Staff
                            </button>
                        </div>
                        
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mt-4">
                            <h4 class="text-sm font-semibold text-blue-900 mb-2">Auto-Generated Fields:</h4>
                            <ul class="text-xs text-blue-700 space-y-1">
                                <li>• <strong>Password:</strong> Will be auto-generated as Staff@YYYY (e.g., Staff@2025 for current year)</li>
                                <li>• <strong>User Account:</strong> Will be created automatically with staff role</li>
                            </ul>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('add-document').addEventListener('click', function() {
        const container = document.getElementById('documents-container');
        const newRow = document.querySelector('.document-row').cloneNode(true);
        newRow.querySelectorAll('input, select').forEach(input => input.value = '');
        container.appendChild(newRow);
    });
</script>
@endpush
@endsection
