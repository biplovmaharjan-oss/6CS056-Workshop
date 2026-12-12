@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" class="btn">Create Course</a>

    <div class="form-group">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off">
    </div>

    <p id="course-error" style="color: red; display: none;"></p>

    @php($isAdmin = auth()->user()->role === 'admin')

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                @if($isAdmin)
                    <th>Owner</th>
                @endif
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    @if($isAdmin)
                        <td>{{ $course->user->name }}</td>
                    @endif
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $isAdmin ? 8 : 7 }}">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const courseError = document.querySelector('#course-error');
    const isAdmin = @json($isAdmin);
    const columnCount = isAdmin ? 8 : 7;

    let searchTimeout;
    let courseController = null;

    // Escape text so course names can't inject HTML
    function escapeHtml(value) {
        return String(value ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function showError(message) {
        courseError.textContent = message;
        courseError.style.display = message ? 'block' : 'none';
    }

    async function searchCourses(search) {
        // Abort the previous request so an old response can't overwrite newer results
        if (courseController) {
            courseController.abort();
        }
        courseController = new AbortController();

        // Build URLSearchParams with the search term
        const params = new URLSearchParams({ search: search });

        try {
            // Send a fetch request to the /courses/search route
            const response = await fetch(`{{ route('courses.search') }}?${params}`, {
                headers: { 'Accept': 'application/json' },
                signal: courseController.signal,
            });

            // Handle server error responses
            if (!response.ok) {
                throw new Error(`Server error (${response.status})`);
            }

            const data = await response.json();
            showError('');

            // Update the table with the returned data
            if (data.courses.length === 0) {
                courseResults.innerHTML = `<tr><td colspan="${columnCount}">No courses found.</td></tr>`;
                return;
            }

            courseResults.innerHTML = data.courses.map(buildTableRow).join('');
        } catch (error) {
            // Cancelled requests are expected - ignore them
            if (error.name === 'AbortError') {
                return;
            }
            console.error(error);
            showError('Could not load courses. Please check your connection and try again.');
        }
    }

    // Debounced search: only send the request after the user stops typing
    searchInput.addEventListener('input', function () {
        // Clear a previous timeout
        clearTimeout(searchTimeout);

        // Create a new timeout
        const value = this.value;
        searchTimeout = setTimeout(() => searchCourses(value), 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
            <tr>
                <td>${course.id}</td>
                <td>${escapeHtml(course.name)}</td>
                ${isAdmin ? `<td>${escapeHtml(course.owner)}</td>` : ''}
                <td>${escapeHtml(course.duration)} weeks</td>
                <td>${Number(course.fee).toFixed(2)}</td>
                <td>${escapeHtml(course.difficulty)}</td>
                <td>${course.is_active ? 'Yes' : 'No'}</td>
                <td>
                    <a href="/courses/${course.id}">View</a>
                    <a href="/courses/${course.id}/edit">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="btn">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
@endpush
