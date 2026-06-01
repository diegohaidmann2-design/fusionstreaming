<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BlogController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogPost::with(['category', 'author'])
            ->orderBy('created_at', 'desc');

        // Search filter
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Status filter
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Category filter
        if ($request->filled('category') && $request->category !== 'all') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        $posts = $query->paginate(15)->withQueryString();
        $categories = BlogCategory::active()->ordered()->get();

        // Calculate stats
        $stats = [
            'total' => BlogPost::count(),
            'published' => BlogPost::where('status', 'published')->count(),
            'drafts' => BlogPost::where('status', 'draft')->count(),
            'fake_views' => BlogPost::sum('fake_views_count') ?? 0,
            'real_views' => BlogPost::sum('real_views_count') ?? 0,
        ];

        return Inertia::render('Admin/Blog/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'stats' => $stats,
            'filters' => $request->only(['search', 'status', 'category'])
        ]);
    }

    public function create()
    {
        $categories = BlogCategory::active()->ordered()->get();
        
        return Inertia::render('Admin/Blog/Create', [
            'categories' => $categories
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_posts,slug',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'category_id' => 'required|exists:blog_categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|boolean',
            'real_views_count' => 'nullable|integer|min:0',
            'fake_views_count' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string'
        ], [
            'title.required' => 'O título do post é obrigatório.',
            'title.max' => 'O título do post não pode ter mais de 255 caracteres.',
            'slug.max' => 'O slug não pode ter mais de 255 caracteres.',
            'slug.unique' => 'Este slug já está em uso. Por favor, escolha outro.',
            'excerpt.required' => 'O resumo do post é obrigatório.',
            'excerpt.max' => 'O resumo não pode ter mais de 500 caracteres.',
            'content.required' => 'O conteúdo do post é obrigatório.',
            'category_id.required' => 'A categoria do post é obrigatória.',
            'category_id.exists' => 'A categoria selecionada não é válida.',
            'featured_image.image' => 'O arquivo deve ser uma imagem válida.',
            'featured_image.max' => 'A imagem não pode ser maior que 2MB.',
            'status.required' => 'O status do post é obrigatório.',
            'status.in' => 'Status inválido. Deve ser: rascunho, publicado ou arquivado.',
            'meta_title.max' => 'O meta título não pode ter mais de 60 caracteres.',
            'meta_description.max' => 'A meta descrição não pode ter mais de 160 caracteres.'
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')
                ->store('blog/images', 'public');
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle meta data
        $validated['meta_data'] = [
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] 
                ? array_map('trim', explode(',', $validated['meta_keywords']))
                : null
        ];

        unset($validated['meta_title'], $validated['meta_description'], $validated['meta_keywords']);

        // Set author
        $validated['author_id'] = auth()->id();

        // Set published_at if publishing
        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        // Handle is_featured field properly
        $validated['is_featured'] = $request->boolean('is_featured', false);
        
        // Add user_id to validated data
        $validated['user_id'] = auth()->id();
        
        // Create the blog post with error handling
        try {
            $post = BlogPost::create($validated);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Erro ao salvar o post: ' . $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post criado com sucesso!');
    }

    public function show(BlogPost $post)
    {
        $post->load(['category', 'author']);
        
        return Inertia::render('Admin/Blog/Show', [
            'post' => $post
        ]);
    }

    public function edit(BlogPost $post)
    {
        $post->load(['category', 'author']);
        $categories = BlogCategory::active()->ordered()->get();
        
        return Inertia::render('Admin/Blog/Edit', [
            'post' => $post,
            'categories' => $categories
        ]);
    }

    public function update(Request $request, BlogPost $post)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:blog_posts,slug,' . $post->id,
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'category_id' => 'required|exists:blog_categories,id',
            'featured_image' => 'nullable|image|max:2048',
            'status' => 'required|in:draft,published,archived',
            'is_featured' => 'nullable|boolean',
            'real_views_count' => 'nullable|integer|min:0',
            'fake_views_count' => 'nullable|integer|min:0',
            'meta_title' => 'nullable|string|max:60',
            'meta_description' => 'nullable|string|max:160',
            'meta_keywords' => 'nullable|string'
        ], [
            'title.required' => 'O título do post é obrigatório.',
            'title.max' => 'O título do post não pode ter mais de 255 caracteres.',
            'slug.max' => 'O slug não pode ter mais de 255 caracteres.',
            'slug.unique' => 'Este slug já está em uso. Por favor, escolha outro.',
            'excerpt.required' => 'O resumo do post é obrigatório.',
            'excerpt.max' => 'O resumo não pode ter mais de 500 caracteres.',
            'content.required' => 'O conteúdo do post é obrigatório.',
            'category_id.required' => 'A categoria do post é obrigatória.',
            'category_id.exists' => 'A categoria selecionada não é válida.',
            'featured_image.image' => 'O arquivo deve ser uma imagem válida.',
            'featured_image.max' => 'A imagem não pode ser maior que 2MB.',
            'status.required' => 'O status do post é obrigatório.',
            'status.in' => 'Status inválido. Deve ser: rascunho, publicado ou arquivado.',
            'meta_title.max' => 'O meta título não pode ter mais de 60 caracteres.',
            'meta_description.max' => 'A meta descrição não pode ter mais de 160 caracteres.'
        ]);

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')
                ->store('blog/images', 'public');
        } else {
            // Preserve existing image if no new image uploaded
            unset($validated['featured_image']);
        }

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
        }

        // Handle meta data
        $validated['meta_data'] = [
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_description' => $validated['meta_description'] ?? null,
            'meta_keywords' => $validated['meta_keywords'] 
                ? array_map('trim', explode(',', $validated['meta_keywords']))
                : null
        ];

        unset($validated['meta_title'], $validated['meta_description'], $validated['meta_keywords']);

        // Handle is_featured field properly
        $validated['is_featured'] = $request->boolean('is_featured', false);
        
        // Set published_at if publishing for the first time
        if ($validated['status'] === 'published' && $post->status !== 'published') {
            $validated['published_at'] = now();
        }

        // Update the blog post with error handling
        try {
            $post->update($validated);
        } catch (\Exception $e) {
            return redirect()->back()
                ->withErrors(['error' => 'Erro ao atualizar o post: ' . $e->getMessage()])
                ->withInput();
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post atualizado com sucesso!');
    }

    public function destroy(BlogPost $post)
    {
        // Delete featured image
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }

        $post->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post excluído com sucesso!');
    }

    // API methods for admin panel
    public function apiIndex(Request $request)
    {
        $query = BlogPost::with(['category', 'author'])
            ->selectRaw('blog_posts.*, 
                (SELECT COUNT(*) FROM blog_posts bp WHERE bp.category_id = blog_posts.category_id) as category_posts_count')
            ->orderBy('created_at', 'desc');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->byCategory($request->category);
        }

        $posts = $query->paginate(15);

        return response()->json($posts);
    }

    public function bulkAction(Request $request)
    {
        $validated = $request->validate([
            'action' => 'required|in:publish,unpublish,archive,delete',
            'post_ids' => 'required|array',
            'post_ids.*' => 'exists:blog_posts,id'
        ]);

        $posts = BlogPost::whereIn('id', $validated['post_ids']);

        switch ($validated['action']) {
            case 'publish':
                $posts->update([
                    'status' => 'published',
                    'published_at' => now()
                ]);
                break;
            case 'unpublish':
                $posts->update(['status' => 'draft']);
                break;
            case 'archive':
                $posts->update(['status' => 'archived']);
                break;
            case 'delete':
                $postsToDelete = $posts->get();
                foreach ($postsToDelete as $post) {
                    if ($post->featured_image) {
                        Storage::disk('public')->delete($post->featured_image);
                    }
                }
                $posts->delete();
                break;
        }

        return response()->json([
            'message' => 'Ação executada com sucesso!',
            'count' => count($validated['post_ids'])
        ]);
    }
}
