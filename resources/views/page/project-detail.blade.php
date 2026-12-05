@extends('layouts.app')

@section('title', 'Project Detail - ' . $project->title)

@section('content')
<div class="mb-4">
    <a href="{{ route('project.index') }}" class="btn btn-outline-secondary btn-sm">
        &larr; Kembali ke Daftar Project
    </a>
</div>
<div class="row g-4 align-items-stretch mb-5">
    <div class="col-md-7">
        <div class="card h-100 shadow-sm border-0">
            <div class="ratio ratio-16x9">
                <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}" class="img-fluid w-100 h-100 object-fit-cover">
            </div>
        </div>
    </div>
    <div class="col-md-5">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-body p-4 p-lg-5">
                <p class="small text-uppercase text-primary fw-semibold mb-2">Detail Project</p>
                <h1 class="h2 fw-bold mb-3">{{ $project->title }}</h1>
                <p class="text-secondary mb-4">{{ $project->description }}</p>
                <hr class="my-4">
                <dl class="row gy-3 mb-0">
                    <dt class="col-sm-4 text-muted">Teknologi</dt>
                    <dd class="col-sm-8 mb-0">{{ $project->teknologi }}</dd>
                    <dt class="col-sm-4 text-muted">Tahun Rilis</dt>
                    <dd class="col-sm-8 mb-0">{{ $project->release_year }}</dd>
                    <dt class="col-sm-4 text-muted">Platform</dt>
                    <dd class="col-sm-8 mb-0">{{ $project->platform }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>
@endsection