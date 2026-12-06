<nav class="navbar navbar-expand-lg navbar-light shadow-sm {{ Request::is('/') ? 'mb-0' : 'mb-4' }}" style="background-color: #c2e900;">
    <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
            <img src="{{ asset('images/Toge-Pixel-Long.jpg') }}" alt="Toge Productions" style="height: 42px; width: auto;">
        </a>
        <div class="collapse navbar-collapse" id="siteNavigation">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link {{ Request::is('about') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">About</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/project') }}" class="nav-link {{ Request::is('project') || Request::is('project/*') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">Games</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/publishing') }}" class="nav-link {{ Request::is('publishing') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">Publishing</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/careers') }}" class="nav-link {{ Request::is('careers') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">Careers</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active fw-bold text-dark' : 'fw-semibold text-dark' }}">Contact Us</a>
                </li>
            </ul>
        </div>
        <div class="d-flex align-items-center gap-2 ms-auto ms-lg-2">
            @auth
                <a href="{{ route('admin.dashboard') }}" class="btn btn-dark btn-sm px-3">Dashboard Admin</a>
            @else
                <a href="{{ route('admin.login') }}" class="btn btn-dark btn-sm px-3">Login Admin</a>
            @endauth
            <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#siteNavigation" aria-controls="siteNavigation" aria-expanded="false" aria-label="Buka menu navigasi">
                <span class="navbar-toggler-icon"></span>
            </button>
        </div>
    </div>
</nav>
