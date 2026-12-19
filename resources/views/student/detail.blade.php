@extends('layouts.app')
@section('title', 'Student Details')
@section('content')
    <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Student Details</h1>
    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
        <h2 class="mb-4 text-xl font-semibold text-gray-900">{{ $student->name }}</h2>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div><p class="text-sm text-gray-500">ID</p><p class="mt-1 font-medium text-gray-900">{{ $student->id }}</p></div>
            <div><p class="text-sm text-gray-500">Name</p><p class="mt-1 font-medium text-gray-900">{{ $student->name }}</p></div>
            <div><p class="text-sm text-gray-500">Email</p><p class="mt-1 font-medium text-gray-900 break-words">{{ $student->email }}</p></div>
            <div><p class="text-sm text-gray-500">Phone</p><p class="mt-1 font-medium text-gray-900">{{ $student->phone }}</p></div>
            <div class="md:col-span-2"><p class="text-sm text-gray-500">Address</p><p class="mt-1 text-gray-900">{{ $student->address }}</p></div>
            <div><p class="text-sm text-gray-500">Date of Birth</p><p class="mt-1 font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') }}</p></div>
            <div><p class="text-sm text-gray-500">Age</p><p class="mt-1 font-medium text-gray-900">{{ $student->age ?? 'Not available' }}</p></div>
        </div>
    </div>
    <div class="mt-6 flex flex-col gap-3 sm:flex-row">
        <a href="{{ route('students.edit', $student) }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Edit Student</a>
        <a href="{{ route('students.index') }}" class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Back to Students</a>
    </div>
@endsection
