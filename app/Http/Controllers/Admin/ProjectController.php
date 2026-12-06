<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;

class ProjectController extends Controller
{
    public function index(): View
    {
        return view('admin.project.index', [
            'projects' => Project::latest()->paginate(10),
        ]);
    }

    public function exportPdf(): Response
    {
        return Pdf::loadView('admin.project.pdf', [
            'projects' => Project::latest()->get(),
        ])
            ->setPaper('a4', 'landscape')
            ->stream('laporan-game.pdf');
    }

    public function create(): View
    {
        return view('admin.project.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teknologi' => ['nullable', 'string', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'release_year' => ['nullable', 'integer', 'min:1970', 'max:2100'],
            'platform' => ['nullable', 'string', 'max:255'],
        ]);
        $validated['image'] = $this->storeImage($request);
        Project::create($validated);
        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data game berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.project.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'teknologi' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'release_year' => ['nullable', 'integer', 'min:1970', 'max:2100'],
            'platform' => ['nullable', 'string', 'max:255'],
        ]);
        $oldImage = $project->image;
        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeImage($request);
        } else {
            unset($validated['image']);
        }
        $project->update($validated);
        if ($request->hasFile('image')) {
            $this->deleteUploadedImage($oldImage);
        }
        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data game berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $image = $project->image;
        $project->delete();
        $this->deleteUploadedImage($image);
        return redirect()
            ->route('admin.project.index')
            ->with('success', 'Data game berhasil dihapus.');
    }

    private function storeImage(Request $request): string
    {
        $path = $request->file('image')->store('project-images', 'public');
        if ($path === false) {
            throw new RuntimeException('Gambar game gagal disimpan.');
        }
        return $path;
    }

    private function deleteUploadedImage(?string $path): void
    {
        if ($path === null || ! Str::startsWith($path, 'project-images/')) {
            return;
        }
        if (! Storage::disk('public')->delete($path)) {
            throw new RuntimeException('Gambar game gagal dihapus dari penyimpanan.');
        }
    }
}
