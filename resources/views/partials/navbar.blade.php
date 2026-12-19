<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6 lg:max-w-6xl">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>
        <div class="flex flex-col gap-1 text-sm font-medium md:flex-row md:items-center md:gap-2">
            @auth
                <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">Students</a>
                <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">Courses</a>
                <span class="px-3 py-2 text-gray-300">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left hover:bg-gray-700 md:w-auto">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}" class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">Register</a>
                <a href="{{ route('login') }}" class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
