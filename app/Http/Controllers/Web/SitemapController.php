<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Support\Seo;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $services = Service::active()->get();
        $products = Product::active()->get();
        $projects = Project::active()->where('slug', 'not like', '%-demo')->where('name', 'not like', '%(Demo)%')->get();
        $posts = BlogPost::published()->get();

        $content = view('pages.sitemap', compact('services', 'products', 'projects', 'posts'))->render();

        $headers = ['Content-Type' => 'application/xml; charset=utf-8'];
        if (!Seo::indexable()) $headers['X-Robots-Tag'] = 'noindex, nofollow';
        return response($content, 200, $headers);
    }

    public function robots(): Response
    {
        $sitemapUrl = Seo::url('sitemap');
        $body = "User-agent: *\n"
            . "Disallow: /admin\n"
            . "Disallow: /admin/\n"
            . "Disallow: /yapay-zeka-ile-tasarla/gorsel/\n"
            . "Disallow: /yapay-zeka-ile-tasarla/indir/\n"
            . (Seo::indexable() ? "Allow: /\n\nSitemap: {$sitemapUrl}\n" : "Disallow: /\n");

        return response($body, 200, ['Content-Type' => 'text/plain; charset=utf-8']);
    }
}
