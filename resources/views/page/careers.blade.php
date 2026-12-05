@extends('layouts.app')
@section('title', 'Karier')

@section('content')
<div class="ratio ratio-21x9 mb-4">
    <img
    src="{{ asset('images/1080x360.jpg') }}"
    alt="Tim bekerja bersama di studio"
        class="w-100 h-100 object-fit-cover">
</div>
<div class="row justify-content-center">
    <main class="col-lg-10 col-xl-9 text-secondary">
        <section aria-labelledby="career-title">
            <h1 id="career-title" class="h4 text-center text-info fw-bold mb-3">Bergabunglah dengan Keluarga Toge!</h1>
            <hr class="my-3">
            <p>Kami membuat game bersama dan tumbuh bersama sebagai sebuah tim.</p>
            <p>
                Saat bergabung dengan Toge Productions, kamu akan bekerja bersama orang-orang hebat di industri game
                yang benar-benar peduli pada medium ini. Kita akan menciptakan game orisinal, saling membantu
                mengembangkan kemampuan, dan menerbitkan karya yang kita banggakan.
            </p>
            <p>
                Kami menawarkan gaji yang kompetitif, tunjangan yang baik, lingkungan kerja yang suportif,
                serta kesempatan untuk berkembang bersama tim yang penuh semangat.
            </p>
            <!-- <p class="mt-4 mb-3">
                Ada pertanyaan? Hubungi kami melalui
                <a href="https://www.facebook.com/togeproductions/">Facebook</a>,
                <a href="https://x.com/togeproductions">X</a>, atau
                <a href="https://www.instagram.com/togeproductions/">Instagram</a>.
            </p>
            <div class="d-flex gap-2 mb-4" aria-label="Media sosial Toge Productions">
                <a class="btn btn-primary btn-sm fw-bold" href="https://www.facebook.com/togeproductions/" aria-label="Facebook">f</a>
                <a class="btn btn-dark btn-sm fw-bold" href="https://x.com/togeproductions" aria-label="X">X</a>
                <a class="btn btn-danger btn-sm fw-bold" href="https://www.instagram.com/togeproductions/" aria-label="Instagram">◎</a>
            </div> -->
        </section>
        <hr class="border-success opacity-100 my-4">
        <section aria-labelledby="openings-title" class="mb-5">
            <h2 id="openings-title" class="h5 text-center text-info mb-4">Lowongan Kerja Saat Ini</h2>
            <p class="text-info mb-1">Belum ada lowongan</p>
            <p class="small mb-0">
                Halaman yang kamu cari belum tersedia. Silakan periksa kembali nanti atau gunakan navigasi di atas
                untuk membuka halaman lain.
            </p>
        </section>
    </main>
</div>
@endsection