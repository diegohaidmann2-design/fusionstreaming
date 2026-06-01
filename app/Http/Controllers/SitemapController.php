<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index()
    {
        $sitemap = '<?xml version="1.0" encoding="UTF-8"?>';
        $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        
        $baseUrl = config('app.url');
        
        // Páginas principais - Otimizadas para SEO IPTV
        $pages = [
            ['url' => '/', 'priority' => '1.0', 'changefreq' => 'daily', 'lastmod' => now()],
            ['url' => '/planos', 'priority' => '0.95', 'changefreq' => 'weekly', 'lastmod' => now()],
            ['url' => '/servicos', 'priority' => '0.90', 'changefreq' => 'weekly', 'lastmod' => now()],
            ['url' => '/contato', 'priority' => '0.85', 'changefreq' => 'monthly', 'lastmod' => now()],
            ['url' => '/blog', 'priority' => '0.85', 'changefreq' => 'daily', 'lastmod' => now()],
        ];
        
        foreach ($pages as $page) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . $baseUrl . $page['url'] . '</loc>';
            $sitemap .= '<lastmod>' . ($page['lastmod'] ?? now())->toISOString() . '</lastmod>';
            $sitemap .= '<changefreq>' . $page['changefreq'] . '</changefreq>';
            $sitemap .= '<priority>' . $page['priority'] . '</priority>';
            $sitemap .= '</url>';
        }
        
        // Posts do blog
        $blogPosts = BlogPost::where('status', 'published')
            ->orderBy('published_at', 'desc')
            ->get();
            
        foreach ($blogPosts as $post) {
            $sitemap .= '<url>';
            $sitemap .= '<loc>' . $baseUrl . '/blog/' . $post->slug . '</loc>';
            $sitemap .= '<lastmod>' . $post->updated_at->toISOString() . '</lastmod>';
            $sitemap .= '<changefreq>monthly</changefreq>';
            $sitemap .= '<priority>0.7</priority>';
            $sitemap .= '</url>';
        }
        
        $sitemap .= '</urlset>';
        
        return response($sitemap, 200, [
            'Content-Type' => 'application/xml'
        ]);
    }
}