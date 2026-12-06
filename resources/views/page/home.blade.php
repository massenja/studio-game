@extends('layouts.app')
@section('title', 'Home')

@section('content')
    <style>
        .home-hero {
            overflow: hidden;
        }

        .home-hero .carousel-item {
            height: clamp(24rem, 54vw, 40rem);
        }

        .home-hero .carousel-item::after {
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, rgba(0, 0, 0, .78), rgba(0, 0, 0, .38) 58%, rgba(0, 0, 0, .08));
            content: "";
        }

        .home-hero .carousel-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .home-hero-copy {
            position: absolute;
            inset: 0;
            z-index: 2;
            display: flex;
            align-items: center;
            pointer-events: none;
        }

        .home-hero-copy a {
            pointer-events: auto;
        }

        .home-hero .carousel-caption {
            z-index: 3;
            right: 4%;
            bottom: 1.5rem;
            left: auto;
        }

        .home-game-card img {
            transition: transform .25s ease;
        }

        .home-game-card:hover img {
            transform: scale(1.04);
        }

        @media (max-width: 767.98px) {
            .home-hero .carousel-item {
                height: 34rem;
            }

            .home-hero-copy h1 {
                font-size: 2.4rem;
            }

            .home-hero .carousel-caption {
                display: none;
            }
        }
    </style>

    <section class="home-hero position-relative">
        <div id="homeGamesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000" data-bs-pause="hover">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Coffee Talk"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="1" aria-label="A Space for the Unbound"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="2" aria-label="When the Past Was Around"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="3" aria-label="Necronator: Dead Wrong"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="4" aria-label="Rising Hell"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="{{ asset('images/hero-coffee-talk.png') }}" alt="Coffee Talk">
                    <div class="carousel-caption">
                        <span class="badge text-bg-dark bg-opacity-75 fs-6">Coffee Talk</span>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/hero-a-space-for-the-unbound.png') }}" alt="A Space for the Unbound">
                    <div class="carousel-caption">
                        <span class="badge text-bg-dark bg-opacity-75 fs-6">A Space for the Unbound</span>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/hero-when-the-past-was-around.png') }}" alt="When the Past Was Around">
                    <div class="carousel-caption">
                        <span class="badge text-bg-dark bg-opacity-75 fs-6">When the Past Was Around</span>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/hero-necronator.png') }}" alt="Necronator: Dead Wrong">
                    <div class="carousel-caption">
                        <span class="badge text-bg-dark bg-opacity-75 fs-6">Necronator: Dead Wrong</span>
                    </div>
                </div>
                <div class="carousel-item">
                    <img src="{{ asset('images/hero-rising-hell.png') }}" alt="Rising Hell">
                    <div class="carousel-caption">
                        <span class="badge text-bg-dark bg-opacity-75 fs-6">Rising Hell</span>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#homeGamesCarousel" data-bs-slide="prev" aria-label="Sebelumnya">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#homeGamesCarousel" data-bs-slide="next" aria-label="Berikutnya">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
            </button>
        </div>
        <div class="home-hero-copy">
            <div class="container">
                <div class="col-lg-7 col-xl-6 text-white">
                    <span class="badge text-bg-warning text-dark px-3 py-2">Studio game independen Indonesia</span>
                    <h1 class="display-4 fw-bold mt-3 mb-3">Jelajahi game Toge Productions.</h1>
                    <p class="lead text-white mb-4">Temukan game yang kami kembangkan dan terbitkan.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="{{ route('project.index') }}" class="btn btn-warning fw-semibold px-4">Jelajahi Game</a>
                        <a href="{{ url('/about') }}" class="btn btn-outline-light px-4">Tentang Kami</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-success text-dark py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <p class="text-uppercase fw-bold small mb-2">Tentang Studio</p>
                    <h2 class="h3 fw-bold mb-2">Toge Productions adalah studio game independen dari Indonesia.</h2>
                    <p class="mb-3">Kami mengembangkan dan menerbitkan game untuk dinikmati para pemain.</p>
                    <a href="{{ url('/about') }}" class="btn btn-dark btn-sm px-3">Kenal Toge Productions</a>
                </div>
                <div class="col-lg-4">
                    <p class="fw-semibold mb-2">Ikuti kabar terbaru kami</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a href="https://www.facebook.com/togeproductions" class="btn btn-outline-dark btn-sm" aria-label="Facebook">Facebook</a>
                        <a href="https://twitter.com/togeproductions" class="btn btn-outline-dark btn-sm" aria-label="X">X</a>
                        <a href="https://www.youtube.com/user/togeproductions" class="btn btn-outline-dark btn-sm" aria-label="YouTube">YouTube</a>
                        <a href="https://www.togeproductions.com/feed/" class="btn btn-outline-dark btn-sm" aria-label="RSS">RSS</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="position-relative z-1 bg-dark text-white py-4 py-md-5">
        <div class="container">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
                <div>
                    <p class="text-warning text-uppercase fw-semibold small mb-1">Pilihan Game</p>
                    <h2 class="h3 mb-0">Games by Toge Productions</h2>
                </div>
                <a href="{{ route('project.index') }}" class="btn btn-outline-warning">Lihat Semua Game</a>
            </div>
            <div class="row g-3 g-md-4">
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/kriegsfronttactics.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Kriegsfront Tactics"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Kriegsfront Tactics</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/Necronator_banner.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Necronator: Dead Wrong"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Necronator: Dead Wrong</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/aspace.jpg') }}" class="w-100 h-100 object-fit-cover" alt="A Space for the Unbound"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">A Space for the Unbound</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/when-thepast.jpg') }}" class="w-100 h-100 object-fit-cover" alt="When the Past Was Around"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">When the Past Was Around</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/coffeetalk.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Coffee Talk"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Coffee Talk</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/infectonator.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Infectonator 3: Apocalypse"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Infectonator 3: Apocalypse</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/rage-in-space.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rage in Peace"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Rage in Peace</h3></div>
                    </article>
                </div>
                <div class="col-6 col-md-4 col-lg-3">
                    <article class="card home-game-card h-100 bg-black text-white border-0 shadow-sm overflow-hidden">
                        <div class="ratio ratio-16x9"><img src="{{ asset('images/rising-hell.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rising Hell"></div>
                        <div class="card-body py-3"><h3 class="h6 mb-0">Rising Hell</h3></div>
                    </article>
                </div>
            </div>
        </div>
    </section>
@endsection