<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestLink;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TestLinkController extends Controller
{
    public function index()
    {
        $testLinks = TestLink::with('testRequests')
            ->withCount('testRequests')
            ->orderBy('priority')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/TestLinks/Index', [
            'testLinks' => $testLinks,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/TestLinks/Create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'is_adult' => 'boolean',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        TestLink::create($validated);

        return redirect()->route('admin.test-links.index')
            ->with('success', 'Link de teste criado com sucesso!');
    }

    public function show(TestLink $testLink)
    {
        $testLink->load(['testRequests' => function($query) {
            $query->latest()->limit(50);
        }]);

        return Inertia::render('Admin/TestLinks/Show', [
            'testLink' => $testLink,
        ]);
    }

    public function edit(TestLink $testLink)
    {
        return Inertia::render('Admin/TestLinks/Edit', [
            'testLink' => $testLink,
        ]);
    }

    public function update(Request $request, TestLink $testLink)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'url' => 'required|url|max:500',
            'username' => 'nullable|string|max:255',
            'password' => 'nullable|string|max:255',
            'is_adult' => 'boolean',
            'is_active' => 'boolean',
            'priority' => 'integer|min:0',
            'notes' => 'nullable|string|max:1000',
        ]);

        $testLink->update($validated);

        return redirect()->route('admin.test-links.index')
            ->with('success', 'Link de teste atualizado com sucesso!');
    }

    public function destroy(TestLink $testLink)
    {
        $testLink->delete();

        return redirect()->route('admin.test-links.index')
            ->with('success', 'Link de teste excluído com sucesso!');
    }

    public function toggleStatus(TestLink $testLink)
    {
        $testLink->update(['is_active' => !$testLink->is_active]);

        $status = $testLink->is_active ? 'ativado' : 'desativado';
        
        return redirect()->back()
            ->with('success', "Link de teste $status com sucesso!");
    }
}
