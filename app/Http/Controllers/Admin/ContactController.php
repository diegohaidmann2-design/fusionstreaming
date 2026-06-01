<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Carbon\Carbon;

class ContactController extends Controller
{
    /**
     * Listar todos os contatos
     */
    public function index(Request $request)
    {
        $query = Lead::query()
            ->where('interest', 'LIKE', '%Contato Geral%')
            ->orWhere('message', 'LIKE', '%Contato via formulário do site%')
            ->orderBy('created_at', 'desc');

        // Filtro por data
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtro por nome ou email
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'LIKE', "%{$search}%")
                  ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $contacts = $query->paginate(15)->withQueryString();

        // Estatísticas
        $stats = [
            'total' => Lead::where('interest', 'LIKE', '%Contato Geral%')->count(),
            'today' => Lead::where('interest', 'LIKE', '%Contato Geral%')
                ->whereDate('created_at', Carbon::today())->count(),
            'this_week' => Lead::where('interest', 'LIKE', '%Contato Geral%')
                ->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count(),
            'this_month' => Lead::where('interest', 'LIKE', '%Contato Geral%')
                ->whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        return Inertia::render('Admin/Contacts/Index', [
            'contacts' => $contacts,
            'stats' => $stats,
            'filters' => $request->only(['search', 'date_from', 'date_to'])
        ]);
    }

    /**
     * Visualizar contato específico
     */
    public function show(Lead $contact)
    {
        $contact->load([]);
        
        return Inertia::render('Admin/Contacts/Show', [
            'contact' => $contact
        ]);
    }

    /**
     * Deletar contato específico
     */
    public function destroy(Lead $contact)
    {
        $contact->delete();

        return redirect()->route('admin.contacts.index')
            ->with('success', 'Contato deletado com sucesso!');
    }

    /**
     * Deletar todos os contatos
     */
    public function destroyAll()
    {
        try {
            $deleted = Lead::where('interest', 'LIKE', '%Contato Geral%')
                ->orWhere('message', 'LIKE', '%Contato via formulário do site%')
                ->delete();

            return back()->with('success', "Todos os contatos ({$deleted}) foram deletados com sucesso!");
        } catch (\Exception $e) {
            \Log::error('Erro ao deletar todos os contatos: ' . $e->getMessage());
            return back()->with('error', 'Erro ao deletar contatos: ' . $e->getMessage());
        }
    }
}