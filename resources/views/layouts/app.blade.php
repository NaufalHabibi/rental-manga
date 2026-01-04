<nav style="background:#333; padding:10px;">
    <a href="{{ route('dashboard') }}" style="color:white; margin-right:15px;">
        Dashboard
    </a>

    @auth
        @if(auth()->user()->role === 'admin')
            <a href="{{ route('categories.index') }}"
               style="color:white; margin-right:15px;">
                Kategori
            </a>
        @endif

        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button style="background:none;border:none;color:white;">
                Logout
            </button>
        </form>
    @endauth
</nav>

<hr>

<main>
    @yield('content')
</main>
