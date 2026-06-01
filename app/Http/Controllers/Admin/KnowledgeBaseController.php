<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotKnowledgeBase;
use Illuminate\Http\Request;
use Inertia\Inertia;

class KnowledgeBaseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = ChatbotKnowledgeBase::query()->ordered();
        
        // Filtro por categoria
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }
        
        // Filtro por status ativo/inativo
        if ($request->has('active')) {
            $query->where('is_active', $request->boolean('active'));
        }
        
        // Filtro por step
        if ($request->filled('step')) {
            $query->where('step_identifier', $request->step);
        }
        
        // Busca por texto
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('question_pattern', 'like', "%{$search}%")
                  ->orWhere('answer_text', 'like', "%{$search}%")
                  ->orWhere('category', 'like', "%{$search}%")
                  ->orWhere('step_identifier', 'like', "%{$search}%");
            });
        }
        
        $knowledge = $query->paginate(20);
        
        // Obter categorias e steps únicos para filtros
        $categories = ChatbotKnowledgeBase::whereNotNull('category')
            ->distinct()
            ->pluck('category')
            ->sort()
            ->values();
            
        $steps = ChatbotKnowledgeBase::distinct()
            ->pluck('step_identifier')
            ->sort()
            ->values();
        
        return Inertia::render('Admin/KnowledgeBase/Index', [
            'knowledge' => $knowledge,
            'categories' => $categories,
            'steps' => $steps,
            'filters' => $request->only(['category', 'active', 'step', 'search']),
            'stats' => [
                'total' => ChatbotKnowledgeBase::count(),
                'active' => ChatbotKnowledgeBase::active()->count(),
                'inactive' => ChatbotKnowledgeBase::where('is_active', false)->count(),
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'question_pattern' => 'required|string|max:500',
            'answer_text' => 'required|string',
            'category' => 'nullable|string|max:100',
            'step_identifier' => 'required|string|max:50',
            'options' => 'nullable|array',
            'display_order' => 'nullable|integer|min:0',
            'metadata' => 'nullable|array'
        ]);
        
        // Se display_order não fornecido, usar próximo número
        if (!isset($validated['display_order'])) {
            $validated['display_order'] = ChatbotKnowledgeBase::max('display_order') + 1;
        }
        
        ChatbotKnowledgeBase::create($validated);
        
        return back()->with('success', 'Pergunta adicionada à base de conhecimento com sucesso!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ChatbotKnowledgeBase $knowledgeBase)
    {
        return response()->json($knowledgeBase);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChatbotKnowledgeBase $knowledgeBase)
    {
        $validated = $request->validate([
            'question_pattern' => 'required|string|max:500',
            'answer_text' => 'required|string',
            'category' => 'nullable|string|max:100',
            'step_identifier' => 'required|string|max:50',
            'options' => 'nullable|array',
            'display_order' => 'nullable|integer|min:0',
            'metadata' => 'nullable|array'
        ]);
        
        $knowledgeBase->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Base de conhecimento atualizada com sucesso!',
            'data' => $knowledgeBase->fresh()
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChatbotKnowledgeBase $knowledgeBase)
    {
        $knowledgeBase->delete();
        
        return back()->with('success', 'Pergunta removida da base de conhecimento com sucesso!');
    }
    
    /**
     * Toggle active status of a knowledge base item.
     */
    public function toggle(ChatbotKnowledgeBase $knowledgeBase)
    {
        $knowledgeBase->update(['is_active' => !$knowledgeBase->is_active]);
        
        return response()->json([
            'success' => true,
            'is_active' => $knowledgeBase->is_active,
            'message' => $knowledgeBase->is_active ? 'Pergunta ativada!' : 'Pergunta desativada!'
        ]);
    }
    
    /**
     * Bulk actions for multiple items.
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:delete,activate,deactivate',
            'ids' => 'required|array|min:1',
            'ids.*' => 'exists:chatbot_knowledge_base,id'
        ]);
        
        $items = ChatbotKnowledgeBase::whereIn('id', $request->ids);
        
        switch ($request->action) {
            case 'delete':
                $count = $items->count();
                $items->delete();
                return back()->with('success', "{$count} pergunta(s) removida(s) com sucesso!");
                
            case 'activate':
                $count = $items->update(['is_active' => true]);
                return back()->with('success', "{$count} pergunta(s) ativada(s) com sucesso!");
                
            case 'deactivate':
                $count = $items->update(['is_active' => false]);
                return back()->with('success', "{$count} pergunta(s) desativada(s) com sucesso!");
        }
    }
}
