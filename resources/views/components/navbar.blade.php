<nav class="bg-brand-900 text-white shadow-md">
    <div class="mx-auto flex max-w-5xl flex-col gap-3 px-4 py-3 md:flex-row md:items-center md:justify-between md:px-6">

        {{-- Brand --}}
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-wide hover:text-accent-400">
            <span class="text-accent-400">Training</span> Institute
        </a>

        {{-- Links --}}
        <div class="flex min-w-0 flex-col gap-2 md:flex-row md:items-center md:gap-3">

            @auth
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('students.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-brand-800
                              {{ request()->routeIs('students.*') ? 'bg-brand-700 border-b-2 border-accent-400' : '' }}">
                        Students
                    </a>
                    <a href="{{ route('courses.index') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-brand-800
                              {{ request()->routeIs('courses.*') ? 'bg-brand-700 border-b-2 border-accent-400' : '' }}">
                        Courses
                    </a>
                </div>

                <span class="break-words text-sm text-brand-200">
                    Logged in as {{ auth()->user()->name }}{{ auth()->user()->isAdmin() ? ' (Admin)' : '' }}
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="cursor-pointer rounded-md px-3 py-2 text-left text-sm font-medium hover:bg-brand-800 focus:outline-none focus:ring-2 focus:ring-accent-400">
                        Logout
                    </button>
                </form>
            @endauth

            @guest
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('login') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-brand-800
                              {{ request()->routeIs('login') ? 'bg-brand-700 border-b-2 border-accent-400' : '' }}">
                        Login
                    </a>
                    <a href="{{ route('register') }}"
                       class="px-3 py-2 rounded-md text-sm font-medium hover:bg-brand-800
                              {{ request()->routeIs('register') ? 'bg-brand-700 border-b-2 border-accent-400' : '' }}">
                        Register
                    </a>
                </div>
            @endguest

        </div>
    </div>
</nav>