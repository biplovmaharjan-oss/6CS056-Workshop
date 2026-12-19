@extends('layouts.app')
@section('title', 'Courses')
@section('content')
    <div class="mb-6 flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 md:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600">View, search and manage courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Create Course</a>
    </div>

    <div class="mb-4">
        <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." autocomplete="off"
            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 md:max-w-md">
    </div>

    <p id="course-error" class="mb-4 text-sm text-red-600" style="display: none;"></p>

    @php($isAdmin = auth()->user()->role === 'admin')

    <div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="border-b border-gray-200 bg-gray-100 text-gray-700">
                <tr>
                    <th class="px-4 py-3 font-semibold">ID</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    @if($isAdmin)
                        <th class="px-4 py-3 font-semibold">Owner</th>
                    @endif
                    <th class="px-4 py-3 font-semibold">Duration</th>
                    <th class="px-4 py-3 font-semibold">Fee</th>
                    <th class="px-4 py-3 font-semibold">Difficulty</th>
                    <th class="px-4 py-3 font-semibold">Active</th>
                    <th class="px-4 py-3 font-semibold">Actions</th>
                </tr>
            </thead>
            <tbody id="course-results">
                @forelse($courses as $course)
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        @if($isAdmin)
                            <td class="px-4 py-3">{{ $course->user->name }}</td>
                        @endif
                        <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                        <td class="whitespace-nowrap px-4 py-3">{{ number_format($course->fee, 2) }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                        <td class="whitespace-nowrap px-4 py-3">
                            <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                            <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                            <x-delete-form :action="route('courses.destroy', $course)" />
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $isAdmin ? 8 : 7 }}" class="px-4 py-8 text-center text-gray-500">No courses found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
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
                courseResults.innerHTML = `<tr><td colspan="${columnCount}" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>`;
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
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                ${isAdmin ? `<td class="px-4 py-3">${escapeHtml(course.owner)}</td>` : ''}
                <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                <td class="whitespace-nowrap px-4 py-3">${Number(course.fee).toFixed(2)}</td>
                <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>
                <td class="whitespace-nowrap px-4 py-3">
                    <a href="/courses/${course.id}" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">View</a>
                    <a href="/courses/${course.id}/edit" class="rounded-md border border-gray-300 bg-white px-3 py-1 text-sm font-medium text-gray-700 hover:bg-gray-100">Edit</a>
                    <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="cursor-pointer rounded-md border border-red-300 bg-white px-3 py-1 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
@endpush
