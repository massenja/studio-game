@extends('layouts.app')

@section('title', 'Publishing')

@section('content')
    <section class="py-4">
        <!-- <div class="mb-4">
            <h1 class="h2 fw-bold">Game Publishing</h1>
            <p class="text-secondary mb-0">Pilihan game yang diterbitkan oleh Toge Productions.</p>
        </div> -->
        <div class="row row-cols-2 row-cols-md-3 row-cols-lg-4 g-4">
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/kriegsfronttactics.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Kriegsfront Tactics">
                    </div>
                    <figcaption class="fw-semibold">Kriegsfront Tactics</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/aspace.jpg') }}" class="w-100 h-100 object-fit-cover" alt="A Space for the Unbound">
                    </div>
                    <figcaption class="fw-semibold">A Space for the Unbound</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/Necronator_banner.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Necronator: Dead Wrong">
                    </div>
                    <figcaption class="fw-semibold">Necronator: Dead Wrong</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/when-thepast.jpg') }}" class="w-100 h-100 object-fit-cover" alt="When the Past Was Around">
                    </div>
                    <figcaption class="fw-semibold">When the Past Was Around</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/coffeetalk.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Coffee Talk">
                    </div>
                    <figcaption class="fw-semibold">Coffee Talk</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/infectonator.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Infectonator 3: Apocalypse">
                    </div>
                    <figcaption class="fw-semibold">Infectonator 3: Apocalypse</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/rage-in-space.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rage in Peace">
                    </div>
                    <figcaption class="fw-semibold">Rage in Peace</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/rising-hell.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Rising Hell">
                    </div>
                    <figcaption class="fw-semibold">Rising Hell</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/she-and-the-light.jpg') }}" class="w-100 h-100 object-fit-cover" alt="She and the Light Bearer">
                    </div>
                    <figcaption class="fw-semibold">She and the Light Bearer</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/my-lovely-daughter.jpg') }}" class="w-100 h-100 object-fit-cover" alt="My Lovely Daughter">
                    </div>
                    <figcaption class="fw-semibold">My Lovely Daughter</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/MagiCat-Main-Art.jpg') }}" class="w-100 h-100 object-fit-cover" alt="MagiCat">
                    </div>
                    <figcaption class="fw-semibold">MagiCat</figcaption>
                </figure>
            </div>
            <div class="col">
                <figure class="mb-0 text-center">
                    <div class="ratio ratio-4x3 mb-2">
                        <img src="{{ asset('images/ultraspace.jpg') }}" class="w-100 h-100 object-fit-cover" alt="Ultraspace">
                    </div>
                    <figcaption class="fw-semibold">Ultraspace</figcaption>
                </figure>
            </div>
        </div>
    </section>
@endsection