@extends('layouts.app')
@section('title', 'Login')
@section('content')
    <div class="mx-auto w-full max-w-md md:mt-10">
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">
            <h1 class="mb-6 text-center text-2xl font-bold text-gray-900">Login</h1>
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <button type="submit" class="mt-2 w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Login</button>
            </form>
            <p class="mt-4 text-center text-sm text-gray-600">
                Don't have an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:underline">Create an account</a>
            </p>
        </div>
    </div>
@endsection
