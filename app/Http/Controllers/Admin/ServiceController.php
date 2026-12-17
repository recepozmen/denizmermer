<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Service;
use App\Support\SiteImage;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('sort_order')->get();
        return view('admin.services.index', compact('services'));
    }

    public function create()
    {
        return view('admin.services.form', ['service' => new Service(['is_active' => true, 'sort_order' => Service::max('sort_order') + 1])]);
    }

    public function store(Request $request)
    {
        $data = $this->validateService($request);
        $service = Service::create($data);
        ActivityLog::record('service_created', $service);
        return redirect()->route('admin.services.index')->with('success', 'Hizmet kategorisi oluşturuldu.');
    }

    public function edit(Service $service)
    {
        return view('admin.services.form', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $this->validateService($request, $service->id);
        $service->update($data);
        ActivityLog::record('service_updated', $service);
        return redirect()->route('admin.services.index')->with('success', 'Hizmet güncellendi.');
    }

    public function destroy(Service $service)
    {
        ActivityLog::record('service_deleted', $service);
        $service->delete();
        return redirect()->route('admin.services.index')->with('success', 'Hizmet silindi.');
    }

    private function validateService(Request $request, ?int $ignoreId = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:services,slug,' . $ignoreId],
            'short_description' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:500'],
            'image_file' => ['nullable', 'image', 'max:4096'],
            'gallery_urls' => ['nullable', 'string'],
            'gallery_files.*' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['nullable', 'integer'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:500'],
        ]);

        $data['slug'] = !empty($data['slug']) ? Str::slug($data['slug']) : Str::slug($data['name']);
        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('image_file')) {
            $data['image'] = '/storage/' . SiteImage::store($request->file('image_file'), 'services');
        }

        if ($request->has('gallery_urls')) $data['gallery'] = SiteImage::galleryPaths($request->input('gallery_urls'), 'gallery_urls');
        if ($request->hasFile('gallery_files')) {
            $gallery = $data['gallery'] ?? [];
            foreach ($request->file('gallery_files') as $file) {
                $gallery[] = '/storage/' . SiteImage::store($file, 'services/gallery', 'gallery_files');
            }
            $data['gallery'] = $gallery;
        }

        unset($data['image_file'], $data['gallery_files'], $data['gallery_urls']);
        return $data;
    }
}
