<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::query()
            ->with(['category', 'author'])
            ->where('status', 'published')
            ->orderBy('published_at', 'desc');

        // Filter by search term
        if ($request->filled('search')) {
            $searchTerm = trim($request->search);
            
            if ($searchTerm) {
                $query->where(function ($q) use ($searchTerm) {
                    $q->where('title', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('excerpt', 'LIKE', '%' . $searchTerm . '%')
                      ->orWhere('content', 'LIKE', '%' . $searchTerm . '%');
                });
            }
        }

        // Filter by category if provided
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $posts = $query->paginate(9);
        $categories = BlogCategory::active()->ordered()->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'selectedCategory' => $request->category,
            'search' => $request->search,
            'seo' => [
                'title' => 'Blog IPTV Brasil - Guias, Tutoriais e Dicas sobre IPTV 2025',
                'description' => 'Blog oficial sobre IPTV com guias completos, tutoriais de instalação IPTV Smarters, listas IPTV, testes grátis e dicas sobre os melhores players. Conteúdo atualizado 2025!',
                'keywords' => 'blog iptv, guia iptv brasil, tutorial iptv smarters, dicas iptv, como funciona iptv, lista iptv gratis, iptv 2025, baixar iptv, configurar iptv player',
                'canonical' => url('/blog')
            ]
        ]);
    }

    public function show(BlogPost $post)
    {
        // Ensure the post is published
        if ($post->status !== 'published') {
            abort(404);
        }

        // Increment real views count
        $post->incrementRealViews();
        
        $post->load(['category', 'author']);

        // Get related posts (same category, excluding current post)
        $relatedPosts = BlogPost::query()
            ->with(['category', 'author'])
            ->where('status', 'published')
            ->where('id', '!=', $post->id)
            ->where('category_id', $post->category_id)
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // If not enough related posts from same category, fill with recent posts
        if ($relatedPosts->count() < 3) {
            $additionalPosts = BlogPost::query()
                ->with(['category', 'author'])
                ->where('status', 'published')
                ->where('id', '!=', $post->id)
                ->whereNotIn('id', $relatedPosts->pluck('id')->toArray())
                ->orderBy('published_at', 'desc')
                ->limit(3 - $relatedPosts->count())
                ->get();

            $relatedPosts = $relatedPosts->merge($additionalPosts);
        }

        return Inertia::render('Blog/Show', [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'seo' => [
                'title' => $post->title . ' | Blog IPTV Brasil',
                'description' => $post->excerpt ?: substr(strip_tags($post->content), 0, 160),
                'keywords' => 'iptv brasil, ' . $post->title . ', ' . ($post->category ? $post->category->name : 'iptv, streaming'),
                'canonical' => url('/blog/' . $post->slug),
                'og_image' => $post->featured_image ? asset('storage/' . $post->featured_image) : asset('images/fusioniptv-hero.jpg')
            ]
        ]);
    }

    public function search(Request $request)
    {
        $query = $request->get('q');
        
        if (!$query) {
            return redirect()->route('blog.index');
        }

        $posts = BlogPost::query()
            ->with(['category', 'author'])
            ->where('status', 'published')
            ->where(function ($q) use ($query) {
                $q->where('title', 'LIKE', "%{$query}%")
                  ->orWhere('excerpt', 'LIKE', "%{$query}%")
                  ->orWhere('content', 'LIKE', "%{$query}%");
            })
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $categories = BlogCategory::active()->ordered()->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'searchQuery' => $query
        ]);
    }

    public function category(BlogCategory $category)
    {
        $posts = BlogPost::query()
            ->with(['category', 'author'])
            ->where('status', 'published')
            ->where('category_id', $category->id)
            ->orderBy('published_at', 'desc')
            ->paginate(9);

        $categories = BlogCategory::active()->ordered()->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'selectedCategory' => $category->slug
        ]);
    }
}