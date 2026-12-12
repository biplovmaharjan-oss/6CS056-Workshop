@extends('layouts.app')
@section('title', 'Students')
@section('content')
    <h1>Students</h1>
    <a href="{{ route('students.create') }}" class="btn">Create Student</a>

    <div class="form-group">
        <label for="student-search">Search Students</label>
        <input type="search" id="student-search" placeholder="Search students..." autocomplete="off">
    </div>

    <p id="student-error" style="color: red; display: none;"></p>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="student-table-body">
            {{-- Students will be loaded using Fetch API --}}
            <tr>
                <td colspan="5">Loading students...</td>
            </tr>
        </tbody>
    </table>

    <div id="student-pagination">
        <button type="button" id="student-previous" class="btn" disabled>Previous</button>
        <span id="student-page">Page 1</span>
        <button type="button" id="student-next" class="btn">Next</button>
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
                    <td colspan="5">No students found.</td>
                </tr>
            `;
            return studentTableRows;
        }

        data.students.forEach(student => {
            studentTableRows += `
                <tr>
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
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
