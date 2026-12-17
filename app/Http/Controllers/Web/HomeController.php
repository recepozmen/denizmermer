<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\Faq;
use App\Models\PageSection;
use App\Models\Product;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;

class HomeController extends Controller
{
    public function index()
    {
        $sections = PageSection::where('page', 'home')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        $orderedKeys = $sections->keys()->toArray();

        $featuredServices = Service::active()->orderBy('sort_order')->limit(8)->get();
        $allServices = Service::active()->orderBy('sort_order')->get();
        $featuredProducts = Product::active()->where('is_featured', true)->limit(6)->get();
        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()->limit(6)->get();
        }
        $featuredProjects = Project::active()->where('slug', 'not like', '%-demo')->with('service')->orderByDesc('is_featured')->orderBy('sort_order')->limit(6)->get();
        $certificates = Certificate::where('is_active', true)->where('title', 'not like', '%Demo%')->orderBy('sort_order')->get();
        $reviews = Review::where('is_approved', true)->where('name', 'not like', '%Demo%')->orderByDesc('is_featured')->orderBy('sort_order')->limit(6)->get();
        $faqs = Faq::where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.home', compact(
            'sections',
            'orderedKeys',
            'featuredServices',
            'allServices',
            'featuredProducts',
            'featuredProjects',
            'certificates',
            'reviews',
            'faqs'
        ));
    }
}
