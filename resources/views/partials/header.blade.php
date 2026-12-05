<nav class="navbar navbar-expand navbar-light shadow-sm mb-4" style="background-color: #c2e900;">
    <div class="container">
        <img class="navbar-brand text-dark fw-bold" src="{{ asset('images/Toge-Pixel-Long.jpg') }}" alt="SPROUT STUDIO" style="height: 50px; width: auto;">
        <div class="navbar-collapse">
            <ul class="navbar-nav ms-auto flex-row flex-wrap">
                <li class="nav-item">
                    <a href="{{ url('/') }}" class="nav-link {{ Request::is('/') ? 'active fw-bold text-dark' : '' }}fw-bold">Home</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/about') }}" class="nav-link {{ Request::is('about') ? 'active fw-bold text-white' : '' }} fw-bold">About</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/project') }}" class="nav-link {{ Request::is('project') || Request::is('project/*') ? 'active fw-bold text-white' : '' }} fw-bold">Games</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/publishing') }}" class="nav-link {{ Request::is('publishing') ? 'active fw-bold text-white' : '' }} fw-bold">Publishing</a>
                </li> 
                <li class="nav-item">
                    <a href="{{ url('/careers') }}" class="nav-link {{ Request::is('careers') ? 'active fw-bold text-white' : '' }} fw-bold">Careers</a>
                </li>
                <li class="nav-item">
                    <a href="{{ url('/contact') }}" class="nav-link {{ Request::is('contact') ? 'active fw-bold text-white' : '' }} fw-bold">Contact Us</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
