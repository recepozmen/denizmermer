<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    @foreach(['home','about','services.index','catalog.index','ai-designer.index','projects.index','quote.index','blog.index','contact.index'] as $routeName)
    <url><loc>{{ \App\Support\Seo::url($routeName) }}</loc></url>
    @endforeach
    @foreach($services as $service)
    <url><loc>{{ \App\Support\Seo::url('services.show', $service->slug) }}</loc><lastmod>{{ $service->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($products as $product)
    <url><loc>{{ \App\Support\Seo::url('catalog.show', $product->slug) }}</loc><lastmod>{{ $product->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($projects as $project)
    <url><loc>{{ \App\Support\Seo::url('projects.show', $project->slug) }}</loc><lastmod>{{ $project->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
    @foreach($posts as $post)
    <url><loc>{{ \App\Support\Seo::url('blog.show', $post->slug) }}</loc><lastmod>{{ $post->updated_at->toAtomString() }}</lastmod></url>
    @endforeach
</urlset>
