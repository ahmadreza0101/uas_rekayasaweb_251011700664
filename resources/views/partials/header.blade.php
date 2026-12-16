<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">{{ config('app.name', 'Laravel') }}</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                @if(auth()->check())
                    @if(auth()->user()->role === 'admin')
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.kategori.index') }}">Kategori Tiket</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tiket.index') }}">Tiket</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.teknisi.index') }}">Teknisi</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('admin.pelapor.index') }}">Pelapor</a></li>
                    @elseif(auth()->user()->role === 'teknisi')
                        <li class="nav-item"><a class="nav-link" href="{{ route('teknisi.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tiket.index') }}">Tiket Saya</a></li>
                    @else
                        <li class="nav-item"><a class="nav-link" href="{{ route('pelapor.dashboard') }}">Dashboard</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tiket.create') }}">Buat Tiket</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ route('tiket.index') }}">Tiket Saya</a></li>
                    @endif
                @endif
            </ul>
            <ul class="navbar-nav">
                @if(auth()->check())
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            {{ auth()->user()->name }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}">Profile</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @else
                    <li class="nav-item"><a class="nav-link" href="{{ route('login') }}">Login</a></li>
                @endif
            </ul>
        </div>
    </div>
</nav>
