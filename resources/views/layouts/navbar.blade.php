<header>
  <nav class="navbar navbar-expand-lg fixed-top bg-light shadow-sm">
    <div class="container-fluid">
      <a class="navbar-brand fw-bold" href="#">Perpusku</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        {{-- Left menu --}}
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link active" aria-current="page" href="#hero">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#about">About</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#books">Books</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#support">Support CS</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact</a>
          </li>
        </ul>

        {{-- Right menu --}}
        <ul class="navbar-nav ms-auto d-flex align-items-center">
          <li class="nav-item me-3">
            <a class="nav-link" href="#">
              <i class="bi bi-cart"></i>
            </a>
          </li>
          <li class="nav-item me-3">
            <a class="nav-link twitter-link" href="#">
              <i class="bi bi-twitter-x"></i>
            </a>
          </li>
          <li class="nav-item me-3">
            <a class="nav-link" href="#">
              <i class="bi bi-instagram"></i>
            </a>
          </li>

          @auth
          {{-- ✅ Dropdown User --}}
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown"
               role="button" data-bs-toggle="dropdown" aria-expanded="false">
              <i class="bi bi-person-circle me-2 fs-5"></i>
              <span>{{ Auth::user()->name }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow" aria-labelledby="navbarDropdown" style="border-radius: 12px;">
              <li>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <i class="bi bi-person me-2"></i> Profil
                </a>
              </li>
              <li>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <i class="bi bi-gear me-2"></i> Pengaturan
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <button type="submit" class="dropdown-item d-flex align-items-center">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                  </button>
                </form>
              </li>
            </ul>
          </li>
          @else
          {{-- Login Button --}}
          <li class="nav-item">
            <a class="nav-link fw-bold" href="{{ url('/login') }}">Login</a>
          </li>
          @endauth
        </ul>
      </div>
    </div>
  </nav>
</header>
