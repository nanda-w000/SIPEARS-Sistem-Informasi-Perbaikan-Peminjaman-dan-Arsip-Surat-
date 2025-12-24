<nav class="navbar navbar-expand-lg navbar-dark bg-custom-green shadow-sm">
  <div class="container">
    <a class="navbar-brand" href="#">Peminjaman Barang</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link" href="{{ route('peminjaman.index') }}">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('users.index') }}">Manajemen User</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('barang.index') }}">Manajemen Barang</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('peminjaman.create') }}">Peminjaman</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('peminjaman.index') }}">Daftar Peminjaman</a>
        </li>
        @auth
        <li class="nav-item">
            <a class="nav-link" href="#" role="button" aria-expanded="false">
                {{ Auth::user()->name }}
            </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('logout') }}">{{ __('logout') }}</a>
        </li>

        @else
        <li class="nav-item">
            <a class="nav-link" href="{{ route('login') }}">Login</a>
        </li>
        @endauth
      </ul>
    </div>
  </div>
</nav>

<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
    @csrf
</form>