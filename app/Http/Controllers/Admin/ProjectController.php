<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Service;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index()
    {
        $projects = Project::with('service')->orderBy('sort_order')->latest()->paginate(15);
        return view('admin.projects.index', compact('projects'));
    }

    public function create()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.projects.form', [
            'project' => new Project(['is_active' => true, 'year' => date('Y')]),
            'services' => $services,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProject($request);
        $project = Project::create($data);
        ActivityLog::record('project_created', $project);
        return redirect()->route('admin.projects.index')->with('success', 'Proje eklendi.');
    }

    public function edit(Project $project)
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.projects.form', compact('project', 'services'));
    }

    public function update(Request $request, Project $project)
    {
        $data = $this->validateProject($request, $project);
        $project->update($data);
        ActivityLog::record('project_updated', $project);
        return redirect()->route('admin.projects.index')->with('success', 'Proje güncellendi.');
    }

    public function destroy(Project $project)
    {
        ActivityLog::record('project_deleted', $project);
        $project->delete();
        return redirect()->route('admin.projects.index')->with('success', 'Proje silindi.');
    }

    private function validateProject(Request $request, ?Project $existing = null): array
    {
        $ignoreId = $existing?->id;
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:projects,slug,' . $ignoreId],
            'service_id' => ['nullable', 'exists:services,id'],
            'location' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'integer', 'min:1995', 'max:2099'],
            'client' => ['nullable', 'string', 'max:150'],
            'description' => ['nullable', 'string'],
            'cover_image' => ['nullable', 'string', 'max:500'],
            'cover_file' => ['nullable', 'image', 'max:4096'],
            'gallery_urls' => ['nullable', 'string'],
            'gallery_files.*' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('cover_file')) {
            $data['cover_image'] = '/storage/' . SiteImage::store($request->file('cover_file'), 'projects', 'cover_file');
        }

        $images = $request->has('gallery_urls') ? SiteImage::galleryPaths($request->input('gallery_urls'), 'gallery_urls') : ($existing?->images ?? []);
        if ($request->hasFile('gallery_files')) {
            foreach ($request->file('gallery_files') as $file) {
                $images[] = '/storage/' . SiteImage::store($file, 'projects/gallery', 'gallery_files');
            }
        }
        if (!$request->has('gallery_urls') && empty($images) && !empty($data['cover_image'])) {
            $images = [$data['cover_image']];
        }
        $data['images'] = $images;

        unset($data['cover_file'], $data['gallery_files'], $data['gallery_urls']);
        return $data;
    }
}
