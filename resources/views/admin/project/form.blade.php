<div class="mb-3">
    <label for="title" class="form-label fw-semibold">Nama game <span class="text-danger">*</span></label>
    <input id="title" name="title" value="{{ old('title', $project->title ?? '') }}" class="form-control @error('title') is-invalid @enderror" maxlength="255" required>
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="description" class="form-label fw-semibold">Deskripsi <span class="text-danger">*</span></label>
    <textarea id="description" name="description" rows="5" class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $project->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3">
    <div class="col-md-6 mb-3">
        <label for="teknologi" class="form-label fw-semibold">Teknologi</label>
        <input id="teknologi" name="teknologi" value="{{ old('teknologi', $project->teknologi ?? '') }}" class="form-control @error('teknologi') is-invalid @enderror" maxlength="255" placeholder="Contoh: Unity, C#">
        @error('teknologi')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
    <div class="col-md-6 mb-3">
        <label for="release_year" class="form-label fw-semibold">Tahun rilis</label>
        <input id="release_year" type="number" name="release_year" value="{{ old('release_year', $project->release_year ?? '') }}" class="form-control @error('release_year') is-invalid @enderror" min="1970" max="2100">
        @error('release_year')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="mb-3">
    <label for="platform" class="form-label fw-semibold">Platform</label>
    <input id="platform" name="platform" value="{{ old('platform', $project->platform ?? '') }}" class="form-control @error('platform') is-invalid @enderror" maxlength="255" placeholder="Contoh: PC, Nintendo Switch">
    @error('platform')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

@if (isset($project))
    <div class="mb-3">
        <p class="form-label fw-semibold mb-2">Gambar saat ini</p>
        <img src="{{ $project->image_url }}" alt="{{ $project->title }}" class="rounded mb-2" style="width: 180px; height: 110px; object-fit: cover;">
    </div>
@endif

<div>
    <label for="image" class="form-label fw-semibold">
        Gambar game <span class="{{ isset($project) ? 'text-secondary' : 'text-danger' }}">{{ isset($project) ? '(opsional saat edit)' : '*' }}</span>
    </label>
    <input id="image" type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="form-control @error('image') is-invalid @enderror" {{ isset($project) ? '' : 'required' }}>
    <div class="form-text">JPG, PNG, atau WEBP; ukuran maksimal 5 MB.</div>
    @error('image')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
