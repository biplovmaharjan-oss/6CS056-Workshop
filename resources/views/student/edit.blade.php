@extends('layouts.app')
@section('title', 'Edit Student')
@section('content')
    <div class="mx-auto w-full md:max-w-2xl">
        <h1 class="mb-4 text-2xl font-bold text-gray-900 md:text-3xl">Edit Student</h1>
        <form action="{{ route('students.update', $student) }}" method="POST" class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
            @csrf
            @method('PUT')
            @include('student._form')
            <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="w-full cursor-pointer rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-100 sm:w-auto">Cancel</a>
            </div>
        </form>
    </div>
@endsection
