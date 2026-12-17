<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Service;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::active()->where('slug', 'not like', '%-demo')->with('service');

        if ($serviceSlug = $request->input('hizmet')) {
            $query->whereHas('service', fn ($q) => $q->where('slug', $serviceSlug));
        }

        $projects = $query->orderByDesc('is_featured')->orderBy('sort_order')->paginate(12)->withQueryString();
        $services = Service::active()->orderBy('sort_order')->get();

        return view('pages.projects.index', compact('projects', 'services'));
    }

    public function show(string $slug)
    {
        $project = Project::active()->with('service')->where('slug', $slug)->firstOrFail();
        $otherProjects = Project::active()->where('slug', 'not like', '%-demo')->where('id', '!=', $project->id)->orderBy('sort_order')->limit(3)->get();

        return view('pages.projects.show', compact('project', 'otherProjects'));
    }
}
