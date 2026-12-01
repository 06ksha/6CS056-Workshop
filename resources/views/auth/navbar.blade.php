<nav>
    @guest
        <a href="/register">Register</a>
        <a href="/login">Login</a>
    @endguest

    @auth
        <a href="/courses">Courses</a>
        <a href="/students">Students</a>

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Log Out</button>
        </form>
    @endauth
</nav>