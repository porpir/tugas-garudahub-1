<header>
    <div class="in">
        <a class="brand" href="{{ route('home') }}">Garuda-Hub</a>
        <a href="{{ route('home') }}">Proyek</a>
        @auth
            @if(auth()->user()->role === 'klien')
                <a href="{{ route('projects.create') }}">Pasang Proyek</a>
            @endif
            @if(auth()->user()->role !== 'admin')
                <a href="{{ route('dashboard') }}">Dasbor</a>
            @endif
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.index') }}">Admin</a>
            @endif
            <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
            <form class="inline" method="post" action="{{ route('logout') }}">
                @csrf
                <button class="sm sec" type="submit">Keluar</button>
            </form>
        @else
            <a href="{{ route('login') }}">Masuk</a>
            <a href="{{ route('register') }}">Daftar</a>
        @endauth
    </div>
</header>
