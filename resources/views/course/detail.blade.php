@extends('layouts.app')
@section('title', 'Course Details')
@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Course Details</h1>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h2 class="mb-4 text-xl font-semibold text-gray-900">{{ $course->name }}</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><p class="text-sm text-gray-500">ID</p><p class="mt-1 font-medium text-gray-900">{{ $course->id }}</p></div>
            <div><p class="text-sm text-gray-500">Name</p><p class="mt-1 font-medium text-gray-900">{{ $course->name }}</p></div>
            <div class="md:col-span-2"><p class="text-sm text-gray-500">Description</p><p class="mt-1 text-gray-900">{{ $course->description }}</p></div>
            <div><p class="text-sm text-gray-500">Duration</p><p class="mt-1 font-medium text-gray-900">{{ $course->duration }} weeks</p></div>
            <div><p class="text-sm text-gray-500">Fee</p><p class="mt-1 font-medium text-gray-900">{{ number_format($course->fee, 2) }}</p></div>
            <div><p class="text-sm text-gray-500">Difficulty</p><p class="mt-1 font-medium text-gray-900">{{ $course->difficulty }}</p></div>
            <div><p class="text-sm text-gray-500">Active</p><p class="mt-1 font-medium text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</p></div>
        </div>
    </div>
    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('courses.edit', $course) }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Edit Course</a>
        <a href="{{ route('courses.index') }}" class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Back to Courses</a>
    </div>
@endsection
