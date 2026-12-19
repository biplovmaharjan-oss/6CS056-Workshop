<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Home') | Training Institute</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="flex min-h-screen flex-col bg-gray-50 text-gray-900">
    @include('partials.navbar')
    <main class="mx-auto w-full flex-1 px-4 py-6 md:px-6 md:py-8 lg:max-w-6xl">
        <x-alert />
        @yield('content')
    </main>
    @include('partials.footer')
    @stack('scripts')
</body>

</html>
