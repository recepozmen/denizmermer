<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::active()->orderBy('sort_order')->get();
        return view('pages.services.index', compact('services'));
    }

    public function show(string $slug)
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $relatedProjects = $service->projects()->where('is_active', true)->where('slug', 'not like', '%-demo')->orderBy('sort_order')->limit(4)->get();
        $usableProducts = $service->products()->where('is_active', true)->limit(6)->get();
        $otherServices = Service::active()->where('id', '!=', $service->id)->orderBy('sort_order')->limit(6)->get();

        return view('pages.services.show', compact('service', 'relatedProjects', 'usableProducts', 'otherServices'));
    }
}
