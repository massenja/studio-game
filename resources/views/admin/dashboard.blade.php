@extends('admin.layout')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-4">
        <h1 class="h2 fw-bold mb-1">Dashboard Admin</h1>
        <p class="text-secondary mb-0">Ringkasan dan pengelolaan katalog game studio.</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-body">
                    <h2 class="h6 text-secondary">Jumlah game</h2>
                    <p class="display-6 fw-bold mb-0">{{ number_format($totalProjects) }}</p>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card h-100">
                <div class="card-body d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div>
                        <h2 class="h5 fw-bold">Kelola katalog</h2>
                        <p class="text-secondary mb-0">Tambah atau perbarui informasi game di website.</p>
                    </div>
                    <a href="{{ route('admin.project.index') }}" class="btn btn-warning text-nowrap">Daftar Game</a>
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-4">
        <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h2 class="h5 mb-0">Game terbaru</h2>
            <a href="{{ route('admin.project.create') }}" class="btn btn-sm btn-warning">+ Tambah Game</a>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-3">Nama Game</th>
                        <th>Tahun Rilis</th>
                        <th>Platform</th>
                        <th class="text-end pe-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentProjects as $project)
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center gap-2">
                                    <img src="{{ $project->image_url }}" alt="" width="56" height="40" class="rounded" style="object-fit: cover;">
                                    <span class="fw-semibold">{{ $project->title }}</span>
                                </div>
                            </td>
                            <td>{{ $project->release_year ?: '—' }}</td>
                            <td>{{ $project->platform ?: '—' }}</td>
                            <td class="text-end pe-3">
                                <a href="{{ route('admin.project.edit', $project) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary py-4">Belum ada data game.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
