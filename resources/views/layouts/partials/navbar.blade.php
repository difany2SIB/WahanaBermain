
<nav>
    <h2>Wahana Bermain</h2>

    <div>
        <a href="/">Beranda</a>
        <a href="/informasi">Informasi Wahana</a>

        @auth
            @if (Auth::user()->role === 'admin')
                <a href="/wahana">Pengelolaan Data</a>
            @endif

            <span>
                {{ Auth::user()->name }} ({{ ucfirst(Auth::user()->role) }})
            </span>

            <form action="{{ route('admin.logout') }}" method="POST" style="display: inline;">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @else
            <a href="/admin/login">Login</a>
            <a href="/register">Register</a>
        @endauth
    </div>
</nav>
