<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-semibold tracking-tight">Training Institute</a>
        <div class="flex flex-wrap items-center gap-1 text-sm">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">
                    Students
                </a>
                <form action="{{ route('logout') }}" method="POST" class="inline-form">
                    @csrf
                    <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-gray-300 hover:bg-gray-700">Log Out ({{ auth()->user()->name }})</button>
                </form>
            @endauth
            @guest
                <a href="{{ route('register') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Register</a>
                <a href="{{ route('login') }}"
                   class="rounded-md px-3 py-2 hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700 font-semibold' : 'text-gray-300' }}">Login</a>
            @endguest
        </div>
    </div>
</nav>
