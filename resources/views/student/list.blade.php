@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Students</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage students.</p>
        </div>
        <a href="{{ route('students.create') }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Create Student</a>
    </div>

    <div class="mb-4">
        <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-md">
    </div>

    <p id="student-error" class="mb-4 text-sm text-red-600" style="display: none;"></p>

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[600px] text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Phone</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="student-table-body">
                {{-- Students will be loaded using Fetch API --}}
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">Loading students...</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div id="student-pagination" class="mt-4 flex items-center justify-between gap-3">
        <button type="button" id="student-previous" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50" disabled>Previous</button>
        <span id="student-page" class="text-sm text-gray-600">Page 1</span>
        <button type="button" id="student-next" class="cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>
@endsection

@push('scripts')
<script>
    // Pagination state
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    const studentSearchInput = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentError = document.querySelector('#student-error');

    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showStudentError(message) {
        studentError.textContent = message;
        studentError.style.display = message ? 'block' : 'none';
    }

    async function loadStudents(page = 1) {
        // Abort the previous request
        if (studentController) {
            studentController.abort();
        }
        // Create a new AbortController
        studentController = new AbortController();

        // Get the current search value
        const search = studentSearchInput.value.trim();

        // Build the URL containing search + page
        const params = new URLSearchParams({ page: page });
        if (search !== '') {
            params.set('search', search);
        }
        const url = `{{ route('students.data') }}?${params}`;

        try {
            // Send the Fetch request
            const response = await fetch(url, {
                headers: { 'Accept': 'application/json' },
                signal: studentController.signal,
            });

            // Check whether the response was successful
            if (!response.ok) {
                throw new Error(`Server error (${response.status})`);
            }

            // Convert the response to JSON
            const data = await response.json();
            showStudentError('');

            // Render the students
            studentTableBody.innerHTML = renderStudents(data);

            // Update the pagination state variables + controls
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }
            // Handle a genuine request error
            console.error(error);
            showStudentError('Could not load students. Please check your connection and try again.');
        }
    }

    function renderStudents(data) {
        let studentTableRows = '';

        if (data.students.length === 0) {
            studentTableRows = `
                <tr>
                    <td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td>
                </tr>
            `;
            return studentTableRows;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(student.email)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(student.phone)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <a href="/students/${student.id}" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                        <a href="/students/${student.id}/edit" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        // Disable Previous on the first page
        previousButton.disabled = currentStudentPage === 1;

        // Disable Next on the last page
        nextButton.disabled = currentStudentPage === lastStudentPage;

        // Display the current page
        pageLabel.textContent = `Page ${currentStudentPage} of ${lastStudentPage}`;
    }

    // Load the first page on initial page load
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounced search - always starts again from page 1
    studentSearchInput.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);
        studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
    });
</script>
@endpush
