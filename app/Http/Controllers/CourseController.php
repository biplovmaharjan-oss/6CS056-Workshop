<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request) {
        $courses = $request->user()->role === 'admin'
            ? Course::with('user')->latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', ['courses' => $courses]);
    }

    public function search(Request $request) {
        // Extract the search parameter
        $search = trim((string) $request->query('search', ''));

        // Build the course query - admins search all, normal users only their own
        $query = $request->user()->role === 'admin'
            ? Course::with('user')
            : $request->user()->courses();

        // Search for courses whose name contains the search term
        if ($search !== '') {
            $query->where('name', 'like', "%{$search}%");
        }

        $courses = $query->latest()->get()->map(fn ($course) => [
            'id' => $course->id,
            'name' => $course->name,
            'owner' => $course->user?->name,
            'duration' => $course->duration,
            'fee' => $course->fee,
            'difficulty' => $course->difficulty,
            'is_active' => $course->is_active,
        ]);

        // Return the matching courses as JSON
        return response()->json(['courses' => $courses]);
    }

    public function create() {
        return view('course.create');
    }

    public function store(Request $request) {
        $course = $request->user()->courses()->create($request->validate($this->rules()));
        
        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course) {
        Gate::authorize('manage-course', $course);
        return view('course.detail', ['course' => $course]);
    }

    public function edit(Course $course) {
        Gate::authorize('manage-course', $course);
        return view('course.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course) {
        Gate::authorize('manage-course', $course);
        $course->update($request->validate($this->rules()));
        
        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course) {
        Gate::authorize('manage-course', $course);
        $course->delete();
        
        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'duration' => 'required|integer|min:1',
            'fee' => 'required|numeric|min:0',
            'difficulty' => ['required', Rule::in(['Easy', 'Medium', 'Hard'])],
            'is_active' => 'boolean',
        ];
    }
}