<aside class="w-64 min-h-screen bg-slate-900 text-white">

    <div class="p-6 text-xl font-bold">
        Education LMS
    </div>

    <nav class="mt-6">

        <a href="{{ route('dashboard') }}" class="block px-6 py-3 hover:bg-slate-800">
            Dashboard
        </a>

        <a href="{{ route('courses.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Courses
        </a>

        <a href="{{ route('modules.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Modules
        </a>

        <a href="{{ route('lessons.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Lessons
        </a>

        <a href="{{ route('student.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Student
        </a>

        <a href="{{ route('quizzes.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Quiz
        </a>

        <a href="{{ route('assignments.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Assignment
        </a>

        <a href="{{ route('users.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Users
        </a>

        <a href="{{ route('profile.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Profile
        </a>

        <a href="{{ route('logout.index') }}" class="block px-6 py-3 hover:bg-slate-800">
            Logout
        </a>

    </nav>

</aside>
