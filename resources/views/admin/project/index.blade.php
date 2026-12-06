@extends('admin.layout')

@section('title', 'Kelola Game')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-4">
        <div>
            <p class="text-uppercase text-secondary fw-semibold small mb-1">Daftar Game</p>
            <h1 class="h2 fw-bold mb-1">Kelola Game</h1>
            <p class="text-secondary mb-0">Tambah, perbarui, atau hapus game dari katalog website.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.project.pdf') }}" class="btn btn-outline-dark">Cetak PDF</a>
            <a href="{{ route('admin.project.create') }}" class="btn btn-warning">+ Tambah Game</a>
        </div>
    </div>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Game</th>
                        <th>Teknologi</th>
                        <th>Tahun</th>
                        <th>Platform</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($projects as $project)
                        <tr>
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    <img src="{{ $project->image_url }}" alt="" class="rounded" width="72" height="52" style="object-fit: cover;">
                                    <div>
                                        <a href="{{ route('admin.project.edit', $project) }}" class="fw-semibold text-dark text-decoration-none">{{ $project->title }}</a>
                                        <div class="small text-secondary">{{ Str::limit($project->description, 58) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>{{ $project->teknologi ?: '—' }}</td>
                            <td>{{ $project->release_year ?: '—' }}</td>
                            <td>{{ $project->platform ?: '—' }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-2">
                                    <a href="{{ route('admin.project.edit', $project) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                    <form action="{{ route('admin.project.destroy', $project) }}" method="POST" onsubmit="return confirm('Hapus data game ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-secondary">Belum ada game. Tambahkan game pertama untuk memulai.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($projects->hasPages())
            <div class="card-footer bg-white border-0 px-4 py-3">
                {{ $projects->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>
@endsection
