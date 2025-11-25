@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="flex">
    <x-sidebar />
    
    <div class="flex-1 ml-64">
        <x-topbar title="Students" subtitle="Manage and monitor student information" />
        
        <div class="p-8">
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h3 class="text-xl font-bold text-gray-900">Student List</h3>
                    <p class="text-gray-600 text-sm mt-1">View and manage all student records</p>
                </div>
                <a href="{{ route('students.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2.5 px-5 rounded-lg inline-flex items-center smooth-transition">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Student
                </a>
            </div>

            @if(session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Search and Filters -->
            <div class="bg-white p-4 rounded-xl shadow-sm border border-gray-200 mb-6">
                <!-- Search Bar -->
                <div class="mb-4 relative">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </div>
                    <input type="text" id="custom_search" 
                        class="block w-full pl-10 pr-3 py-2.5 border border-gray-300 rounded-lg leading-5 bg-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-blue-500 focus:border-blue-500 sm:text-sm" 
                        placeholder="Search students by name, email, or admission number...">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Class</label>
                        <select id="filter_class" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Classes</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Section</label>
                        <select id="filter_section" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Sections</option>
                            @foreach($sections as $section)
                                <option value="{{ $section->id }}">{{ $section->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                        <select id="filter_status" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            <option value="">All Status</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button id="reset_filters" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold py-2 px-4 rounded-lg smooth-transition">
                            Reset Filters
                        </button>
                    </div>
                </div>
            </div>

            <div class="bg-white shadow-sm rounded-xl overflow-hidden border border-gray-200">
                <div class="p-6">
                    <table id="studentsTable" class="display" style="width:100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Admission No</th>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center hidden">
    <div class="bg-white rounded-lg shadow-lg p-6 w-80">
        <h3 class="text-lg font-semibold mb-4">Confirm Deletion</h3>
        <p class="mb-4">Are you sure you want to delete this student? This action cannot be undone.</p>
        <div class="flex justify-end space-x-2">
            <button id="cancelDelete" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 rounded">Cancel</button>
            <button id="confirmDelete" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded">Delete</button>
        </div>
        <form id="deleteForm" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    console.log('jQuery loaded:', typeof $ !== 'undefined');
    console.log('DataTables loaded:', typeof $.fn.DataTable !== 'undefined');
    
    var table = $('#studentsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: '{{ route("students.data") }}',
            data: function(d) {
                d.class_id = $('#filter_class').val();
                d.section_id = $('#filter_section').val();
                d.status = $('#filter_status').val();
            },
            error: function(xhr, error, code) {
                console.error('AJAX Error:', error, code);
                console.error('Response:', xhr.responseText);
            }
        },
        columns: [
            { data: 'id', name: 'id' },
            { data: 'name', name: 'name' },
            { data: 'email', name: 'email' },
            { data: 'admission_no', name: 'admission_no' },
            { data: 'class_name', name: 'class.name' },
            { data: 'section_name', name: 'section.name' },
            { data: 'status_badge', name: 'status' },
            { data: 'actions', name: 'actions', orderable: false, searchable: false }
        ],
        order: [[0, 'desc']],
        pageLength: 10,
        order: [[0, 'desc']],
        pageLength: 10,
        dom: 'lrtip', // Removed 'f' to hide default search
        language: {
            searchPlaceholder: "Search students...",
            processing: '<div class="text-blue-600">Loading...</div>'
        }
    });
    
    console.log('DataTable initialized:', table);

    // Delete button handling
    $('#studentsTable').on('click', '.delete-btn', function() {
        var url = $(this).data('action');
        $('#deleteForm').attr('action', url);
        $('#deleteModal').removeClass('hidden').addClass('flex');
    });
    $('#cancelDelete').click(function() {
        $('#deleteModal').addClass('hidden').removeClass('flex');
    });
    $('#confirmDelete').click(function() {
        $('#deleteForm').submit();
    });

    // Custom Search Listener
    $('#custom_search').keyup(function() {
        table.search($(this).val()).draw();
    });

    // Filter event listeners
    $('#filter_class, #filter_section, #filter_status').change(function() {
        table.draw();
    });

    $('#reset_filters').click(function() {
        $('#filter_class').val('');
        $('#filter_section').val('');
        $('#filter_status').val('');
        table.draw();
    });
});
</script>
@endpush
