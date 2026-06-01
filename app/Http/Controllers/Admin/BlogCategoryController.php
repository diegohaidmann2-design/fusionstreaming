<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogCategory;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogCategoryController extends Controller
{
    public function index()
    {
        $categories = BlogCategory::withCount('posts')
            ->orderBy('name')
            ->get();

        return Inertia::render('Admin/BlogCategories/Index', [
            'categories' => $categories
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/BlogCategories/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:blog_categories,name',
            'description' => 'nullable|string|max:500',
        ]);

        try {
            BlogCategory::create([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
                'is_active' => true,
                'sort_order' => BlogCategory::max('sort_order') + 1,
            ]);

            return redirect()->route('admin.blog.categories.index')
                ->with('success', 'Categoria criada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao criar categoria: ' . $e->getMessage());
        }
    }

    public function show(BlogCategory $category)
    {
        $category->load(['posts' => function ($query) {
            $query->latest()->take(10);
        }]);

        return Inertia::render('Admin/BlogCategories/Show', [
            'category' => $category
        ]);
    }

    public function edit(BlogCategory $category)
    {
        return Inertia::render('Admin/BlogCategories/Edit', [
            'category' => $category
        ]);
    }

    public function update(Request $request, BlogCategory $category)
    {
        $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blog_categories', 'name')->ignore($category->id)
            ],
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        try {
            $category->update([
                'name' => $request->name,
                'slug' => Str::slug($request->name),
                'description' => $request->description,
                'is_active' => $request->boolean('is_active', true),
            ]);

            return redirect()->route('admin.blog.categories.index')
                ->with('success', 'Categoria atualizada com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Erro ao atualizar categoria: ' . $e->getMessage());
        }
    }

    public function destroy(BlogCategory $category)
    {
        try {
            // Verificar se a categoria tem posts vinculados
            if ($category->posts()->count() > 0) {
                return redirect()->back()
                    ->with('error', 'Não é possível excluir uma categoria que possui posts vinculados.');
            }

            $category->delete();

            return redirect()->route('admin.blog.categories.index')
                ->with('success', 'Categoria excluída com sucesso!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao excluir categoria: ' . $e->getMessage());
        }
    }

    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'categories' => 'required|array|min:1',
            'categories.*' => 'exists:blog_categories,id'
        ]);

        try {
            $categories = BlogCategory::whereIn('id', $request->categories);

            switch ($request->action) {
                case 'delete':
                    // Verificar se alguma categoria tem posts vinculados
                    $categoriesWithPosts = $categories->withCount('posts')
                        ->get()
                        ->filter(fn($cat) => $cat->posts_count > 0);

                    if ($categoriesWithPosts->count() > 0) {
                        return redirect()->back()
                            ->with('error', 'Algumas categorias possuem posts vinculados e não podem ser excluídas.');
                    }

                    $categories->delete();
                    $message = 'Categorias excluídas com sucesso!';
                    break;

                case 'activate':
                    $categories->update(['is_active' => true]);
                    $message = 'Categorias ativadas com sucesso!';
                    break;

                case 'deactivate':
                    $categories->update(['is_active' => false]);
                    $message = 'Categorias desativadas com sucesso!';
                    break;
            }

            return redirect()->back()->with('success', $message);
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Erro ao executar ação: ' . $e->getMessage());
        }
    }
}