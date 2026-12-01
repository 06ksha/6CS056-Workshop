<nav style="display: flex; gap: 12px; align-items: center; padding: 10px; border-bottom: 1px solid #ccc; margin-bottom: 16px;">
    @auth
        <a href="{{ route('courses.index') }}">Courses</a>
        <a href="{{ route('students.index') }}">Students</a>
        <span>({{ auth()->user()->name }})</span>

        <form method="POST" action="{{ route('logout') }}" style="display: inline; margin: 0;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @else
        <a href="{{ route('login') }}">Login</a>
        <a href="/register">Register</a>
    @endauth
</nav>