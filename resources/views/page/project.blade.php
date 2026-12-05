@extends('layouts.app')

@section('title', 'Project')

@section('content')
<div class="mb-4">
    <h3 class="fw-bold">Portfolio Project Kami</h3>
    <p class="text-muted">Daftar Project yang pernah diterbitkan.</p>
</div>
<div class="row justify-content-center">
    @foreach ($projects as $project)
    <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
            <a href="{{ route('project.show', $project->id) }}" class="d-block">
                <img src="{{ asset('images/' . $project->image) }}" alt="Project Image"
                    class="card-img-top"
                    style="height: 200px; object-fit: cover;">
            </a>
            <div class="card-body">
                <!-- <span
                        class="badge {{ $project->status == 'selesai' ? 'bg-success' : 'bg-danger' }} mb-2">
                        {{ $project->status }}</span> -->
                <h5 class="card-title">{{ $project->title }}</h5>
                <p class="card-text">{{ Str::limit($project->description, 100) }}</p>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <!-- <div class="mb-2">
                        <small class="text-muted">Tech : {{ $project->teknologi }}</small>
                    </div> -->
                <!-- <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary">Lihat
                        Detail</a> -->
            </div>
        </div>
    </div>
    @endforeach
    <div class="mt-4">
        {{-- Mengatur agar pagination Laravel otomatis menggunakan styling Bootstrap 5 --}}
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>

</div>
@endsection