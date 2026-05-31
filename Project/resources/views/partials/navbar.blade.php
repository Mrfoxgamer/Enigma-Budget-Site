{{-- filepath: c:\Users\Jelle\Desktop\Enigma\Enigma-Budget-Site\Project\resources\views\partials\navbar.blade.php --}}
<header class="topbar">
    <div class="topbar-left">
        <a href="{{ url('/dashboard') }}" class="brand">Enigma</a>
    </div>

    <nav class="topbar-center" aria-label="Hoofdnavigatie">
        <a href="{{ url('/dashboard') }}" class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">Dashboard</a>
        <a href="{{ url('/events') }}" class="nav-link {{ request()->is('events*') ? 'active' : '' }}">Events</a>
        <a href="{{ url('/drafts') }}" class="nav-link {{ request()->is('drafts*') ? 'active' : '' }}">Drafts</a>
        <a href="{{ url('/admin/dashboard') }}" class="nav-link {{ request()->is('admin/dashboard*') ? 'active' : '' }}">Admin dashboard</a>
    </nav>

    <div class="topbar-right">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="logout-button">Logout</button>
        </form>
    </div>
</header>