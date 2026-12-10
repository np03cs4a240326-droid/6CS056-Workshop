
<nav class="bg-gray-900 text-white shadow-md">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">

            <!-- Website Name -->
            <a href="{{ url('/') }}"
               class="text-xl font-bold tracking-wide">
                Training Institute
            </a>

            <!-- Navigation Links -->
            <div class="flex flex-wrap items-center gap-4">

                @auth

                    <a href="{{ route('courses.index') }}"
                       class="hover:text-blue-300 transition
                       {{ request()->routeIs('courses.*') ? 'text-blue-300 font-bold underline underline-offset-8' : '' }}">
                        Courses
                    </a>

                    <a href="{{ route('students.index') }}"
                       class="hover:text-blue-300 transition
                       {{ request()->routeIs('students.*') ? 'text-blue-300 font-bold underline underline-offset-8' : '' }}">
                        Students
                    </a>

                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf

                        <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg transition">
                            Logout
                        </button>
                    </form>

                @endauth

                @guest

                    <a href="{{ route('register') }}"
                       class="hover:text-blue-300 transition">
                        Register
                    </a>

                    <a href="{{ route('login') }}"
                       class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition">
                        Login
                    </a>

                @endguest

            </div>

        </div>

    </div>
</nav>
