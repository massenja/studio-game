@extends('layouts.app')
@section('title', 'Home')

@section('content')
    <section class="sticky-top z-0">
        <div id="homeGamesCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="4500" data-bs-pause="hover">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Coffee Talk"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="1" aria-label="A Space for the Unbound"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="2" aria-label="When the Past Was Around"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="3" aria-label="Necronator: Dead Wrong"></button>
                <button type="button" data-bs-target="#homeGamesCarousel" data-bs-slide-to="4" aria-label="Rising Hell"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="ratio ratio-21x9">
                        <img src="{{ asset('images/hero-coffee-talk.png') }}" class="w-100 h-100 object-fit-cover" alt="Coffee Talk">
                    </div>
                    <div class="carousel-caption text-start">
                        <h1 class="h2 fw-bold text-warning text-uppercase bg-dark bg-opacity-50 d-table p-2 mb-0">Coffee Talk</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="ratio ratio-21x9">
                        <img src="{{ asset('images/hero-a-space-for-the-unbound.png') }}" class="w-100 h-100 object-fit-cover" alt="A Space for the Unbound">
                    </div>
                    <div class="carousel-caption text-start">
                        <h1 class="h2 fw-bold text-warning text-uppercase bg-dark bg-opacity-50 d-table p-2 mb-0">A Space for the Unbound</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="ratio ratio-21x9">
                        <img src="{{ asset('images/hero-when-the-past-was-around.png') }}" class="w-100 h-100 object-fit-cover" alt="When the Past Was Around">
                    </div>
                    <div class="carousel-caption text-start">
                        <h1 class="h2 fw-bold text-warning text-uppercase bg-dark bg-opacity-50 d-table p-2 mb-0">When the Past Was Around</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="ratio ratio-21x9">
                        <img src="{{ asset('images/hero-necronator.png') }}" class="w-100 h-100 object-fit-cover" alt="Necronator: Dead Wrong">
                    </div>
                    <div class="carousel-caption text-start">
                        <h1 class="h2 fw-bold text-warning text-uppercase bg-dark bg-opacity-50 d-table p-2 mb-0">Necronator: Dead Wrong</h1>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="ratio ratio-21x9">
                        <img src="{{ asset('images/hero-rising-hell.png') }}" class="w-100 h-100 object-fit-cover" alt="Rising Hell">
                    </div>
                    <div class="carousel-caption text-start">
                        <h1 class="h2 fw-bold text-warning text-uppercase bg-dark bg-opacity-50 d-table p-2 mb-0">Rising Hell</h1>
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
    </section>
    <section class="position-relative z-1 bg-success text-dark py-5">
        <div class="container">
            <div class="row align-items-center g-3">
                <div class="col-md-9">
                    <h2 class="h5 fw-bold mb-1">Toge Productions adalah studio pengembang dan penerbit game independen dari Indonesia.</h2>
                    <p class="mb-0">Kami mengembangkan game yang kamu nikmati.</p>
                </div>
                <div class="col-md-3">
                    <div class="d-flex justify-content-md-end gap-2">
                        <a href="https://www.facebook.com/togeproductions" class="btn btn-primary btn-sm rounded-circle" aria-label="Facebook">f</a>
                        <a href="https://twitter.com/togeproductions" class="btn btn-dark btn-sm rounded-circle" aria-label="X">X</a>
                        <a href="https://www.youtube.com/user/togeproductions" class="btn btn-danger btn-sm rounded-circle" aria-label="YouTube">▶</a>
                        <a href="https://www.togeproductions.com/feed/" class="btn btn-warning btn-sm rounded-circle" aria-label="RSS">RSS</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="position-relative z-1 bg-dark text-white py-4 py-md-5">
        <div class="container">
            <h2 class="h4 text-center text-warning mb-4">Games by Toge Productions</h2>
            <div class="row g-3 g-md-4">
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/kriegsfronttactics.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Kriegsfront Tactics"></div>
                    <p class="small mb-0">Kriegsfront Tactics</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/Necronator_banner.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Necronator: Dead Wrong"></div>
                    <p class="small mb-0">Necronator: Dead Wrong</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/aspace.jpg') }}" class="w-100 h-100 object-fit-cover" alt="A Space for the Unbound"></div>
                    <p class="small mb-0">A Space for the Unbound</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/when-thepast.jpg') }}" class="w-100 h-100 object-fit-cover" alt="When the Past Was Around"></div>
                    <p class="small mb-0">When the Past Was Around</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/coffeetalk.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Coffee Talk"></div>
                    <p class="small mb-0">Coffee Talk</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/infectonator.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Infectonator 3: Apocalypse"></div>
                    <p class="small mb-0">Infectonator 3: Apocalypse</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/rage-in-space.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rage in Peace"></div>
                    <p class="small mb-0">Rage in Peace</p>
                </div>
                <div class="col-6 col-md-3 text-center">
                    <div class="ratio ratio-16x9 mb-2"><img src="{{ asset('images/rising-hell.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rising Hell"></div>
                    <p class="small mb-0">Rising Hell</p>
                </div>
            </div>
        </div>
    </section>
@endsection