@extends('admin.layout')

@section('title', 'Edit Game')

@section('content')
    <div class="mb-4">
        <a href="{{ route('admin.project.index') }}" class="text-secondary text-decoration-none">&larr; Kembali ke daftar game</a>
    </div>
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="mb-4">
                <p class="text-uppercase text-secondary fw-semibold small mb-1">Daftar Game</p>
                <h1 class="h2 fw-bold mb-1">Edit Game</h1>
                <p class="text-secondary mb-0">Perbarui informasi {{ $project->title }}.</p>
            </div>
            <div class="card">
                <div class="card-body p-4 p-lg-5">
                    <form action="{{ route('admin.project.update', $project) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        @include('admin.project.form', ['project' => $project])
                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('admin.project.index') }}" class="btn btn-light">Batal</a>
                            <button type="submit" class="btn btn-warning">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
