<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Certificate;
use App\Models\PageSection;

class AboutController extends Controller
{
    public function index()
    {
        $sections = PageSection::where('page', 'about')
            ->where('is_visible', true)
            ->orderBy('sort_order')
            ->get()
            ->keyBy('section_key');

        $certificates = Certificate::where('is_active', true)->where('title', 'not like', '%Demo%')->orderBy('sort_order')->get();

        return view('pages.about', compact('sections', 'certificates'));
    }
}
