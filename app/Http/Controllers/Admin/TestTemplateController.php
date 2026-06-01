<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestTemplate;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TestTemplateController extends Controller
{
    public function index()
    {
        $templates = TestTemplate::orderBy('is_default', 'desc')
            ->orderBy('created_at', 'desc')
            ->paginate(15);

        return Inertia::render('Admin/TestTemplates/Index', [
            'templates' => $templates,
        ]);
    }

    public function create()
    {
        return Inertia::render('Admin/TestTemplates/Create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,sms,whatsapp',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'description' => 'nullable|string|max:500',
            'variables' => 'nullable|array',
        ]);

        // Se está marcando como padrão, desmarcar outros templates do mesmo tipo
        if ($request->is_default) {
            TestTemplate::where('type', $request->type)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $validated = $request->validated();
        TestTemplate::create($validated);

        return redirect()->route('admin.test-templates.index')
            ->with('success', 'Template criado com sucesso!');
    }

    public function show(TestTemplate $testTemplate)
    {
        return Inertia::render('Admin/TestTemplates/Show', [
            'template' => $testTemplate,
        ]);
    }

    public function edit(TestTemplate $testTemplate)
    {
        return Inertia::render('Admin/TestTemplates/Edit', [
            'template' => $testTemplate,
        ]);
    }

    public function update(Request $request, TestTemplate $testTemplate)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:email,sms,whatsapp',
            'subject' => 'required|string|max:255',
            'content' => 'required|string',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
            'description' => 'nullable|string|max:500',
            'variables' => 'nullable|array',
        ]);

        // Se está marcando como padrão, desmarcar outros templates do mesmo tipo
        if ($request->is_default && !$testTemplate->is_default) {
            TestTemplate::where('type', $request->type)
                ->where('id', '!=', $testTemplate->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }

        $validated = $request->validated();
        $testTemplate->update($validated);

        return redirect()->route('admin.test-templates.index')
            ->with('success', 'Template atualizado com sucesso!');
    }

    public function destroy(TestTemplate $testTemplate)
    {
        $testTemplate->delete();

        return redirect()->route('admin.test-templates.index')
            ->with('success', 'Template excluído com sucesso!');
    }

    public function preview(Request $request, TestTemplate $testTemplate)
    {
        $variables = $request->get('variables', []);
        $content = $testTemplate->renderContent($variables);

        return response()->json([
            'subject' => $testTemplate->subject,
            'content' => $content,
        ]);
    }

    public function duplicate(TestTemplate $testTemplate)
    {
        $newTemplate = $testTemplate->replicate();
        $newTemplate->name = $testTemplate->name . ' (Cópia)';
        $newTemplate->is_default = false;
        $newTemplate->save();

        return redirect()->route('admin.test-templates.index')
            ->with('success', 'Template duplicado com sucesso!');
    }
}