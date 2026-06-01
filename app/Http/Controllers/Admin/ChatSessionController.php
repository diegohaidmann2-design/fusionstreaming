<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatSession;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ChatSessionController extends Controller
{
    public function index(Request $request)
    {
        $query = ChatSession::query()
            ->orderBy('created_at', 'desc');

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('session_id', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%")
                  ->orWhere('whatsapp', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // Filter by completion
        if ($request->filled('completed')) {
            if ($request->completed === 'yes') {
                $query->where('completed', true);
            } elseif ($request->completed === 'no') {
                $query->where('completed', false);
            }
        }

        $chatSessions = $query->paginate(20);

        return Inertia::render('Admin/ChatSessions/Index', [
            'chatSessions' => $chatSessions,
            'filters' => [
                'search' => $request->search,
                'status' => $request->status,
                'completed' => $request->completed,
            ],
            'stats' => [
                'total' => ChatSession::count(),
                'completed' => ChatSession::where('completed', true)->count(),
                'pending' => ChatSession::where('completed', false)->count(),
            ]
        ]);
    }

    public function show(ChatSession $chatSession)
    {
        return Inertia::render('Admin/ChatSessions/Show', [
            'chatSession' => $chatSession
        ]);
    }

    public function destroy(ChatSession $chatSession)
    {
        $chatSession->delete();

        return back()->with('success', 'Sessão de chat removida com sucesso!');
    }

    public function destroyAll()
    {
        try {
            $count = ChatSession::count();
            ChatSession::truncate();
            
            return back()->with('success', "Todas as {$count} sessões de chat foram removidas!");
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao limpar sessões: ' . $e->getMessage());
        }
    }
    
    // CÓDIGO LEGADO REMOVIDO PERMANENTEMENTE
    // 
    // FUNCIONALIDADES SUBSTITUÍDAS POR: Base de Conhecimento (/admin/knowledge-base)
    // 
    // MOTIVO DA REMOÇÃO: Violação crítica de integridade de dados
    // - conversation_log é agora IMUTÁVEL (histórico real somente leitura)
    // - Configurações editáveis movidas para tabela separada
    // - Separação segura entre dados históricos e configurações
    //
    // NOVA ARQUITETURA SEGURA:
    // ✓ Histórico: Imutável, auditável, confiável
    // ✓ Configurações: Editáveis via interface dedicada
    // ✓ Integridade: Garantida por design
}