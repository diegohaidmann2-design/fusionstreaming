<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        $query = Lead::query();
        
        // Filtros
        if ($request->filled('interest')) {
            $query->where('interest', $request->interest);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }
        
        $leads = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));
        
        return response()->json($leads);
    }
    
    public function show(Lead $lead)
    {
        return response()->json($lead);
    }
    
    public function destroy(Lead $lead)
    {
        $lead->delete();
        
        return back()->with('success', 'Lead removido com sucesso!');
    }
    
    public function destroyAll()
    {
        try {
            $count = Lead::count();
            Lead::truncate(); // Remove todos os leads
            
            return back()->with('success', "Todos os {$count} leads foram removidos com sucesso!");
        } catch (\Exception $e) {
            \Log::error('Erro ao excluir todos os leads: ' . $e->getMessage());
            return back()->with('error', 'Erro ao excluir leads: ' . $e->getMessage());
        }
    }
    
    public function export(Request $request)
    {
        $query = Lead::query();
        
        // Aplicar os mesmos filtros da listagem
        if ($request->filled('interest')) {
            $query->where('interest', $request->interest);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%');
            });
        }
        
        $leads = $query->orderBy('created_at', 'desc')->get();
        
        // Criar cabeçalho profissional do CSV
        $csvContent = "\xEF\xBB\xBF"; // BOM para caracteres especiais
        
        // Cabeçalho da empresa
        $csvContent .= "RELATÓRIO DE LEADS - PONTO SKY\n";
        $csvContent .= "Período de Exportação: " . date('d/m/Y H:i:s') . "\n";
        $csvContent .= "Total de Registros: " . $leads->count() . "\n";
        $csvContent .= "Filtros Aplicados: " . $this->getAppliedFilters($request) . "\n";
        $csvContent .= "\n"; // Linha em branco
        
        // Cabeçalhos das colunas
        $headers = [
            'ID',
            'NOME COMPLETO',
            'E-MAIL',
            'TELEFONE/WHATSAPP',
            'CIDADE',
            'INTERESSE/SERVIÇO',
            'MENSAGEM',
            'DISPOSITIVO',
            'DATA DE CADASTRO',
            'HORÁRIO'
        ];
        
        $csvContent .= implode(';', $headers) . "\n";
        
        // Adicionar dados dos leads
        foreach ($leads as $lead) {
            $row = [
                str_pad($lead->id, 4, '0', STR_PAD_LEFT), // ID formatado
                mb_strtoupper($lead->name), // Nome em maiúsculas
                strtolower($lead->email ?? 'NÃO INFORMADO'), // Email em minúsculas
                $this->formatPhone($lead->phone), // Telefone formatado
                mb_strtoupper($lead->city), // Cidade em maiúsculas
                mb_strtoupper($lead->interest), // Interesse em maiúsculas
                $lead->message ? mb_substr($lead->message, 0, 100) . (mb_strlen($lead->message) > 100 ? '...' : '') : 'NÃO INFORMADO', // Mensagem truncada
                mb_strtoupper($lead->device_type ?? 'NÃO INFORMADO'), // Dispositivo
                $lead->created_at->format('d/m/Y'), // Data
                $lead->created_at->format('H:i:s') // Horário
            ];
            
            // Escapar aspas duplas e adicionar linha
            $row = array_map(function($field) {
                return '"' . str_replace('"', '""', $field) . '"';
            }, $row);
            
            $csvContent .= implode(';', $row) . "\n";
        }
        
        // Rodapé profissional
        $csvContent .= "\n";
        $csvContent .= "ESTATÍSTICAS DO RELATÓRIO\n";
        $csvContent .= "Leads com E-mail;Leads sem E-mail;Dispositivo Mobile;Dispositivo Desktop\n";
        
        $withEmail = $leads->whereNotNull('email')->where('email', '!=', '')->count();
        $withoutEmail = $leads->count() - $withEmail;
        $mobileCount = $leads->where('device_type', 'mobile')->count();
        $desktopCount = $leads->where('device_type', 'desktop')->count();
        
        $csvContent .= "$withEmail;$withoutEmail;$mobileCount;$desktopCount\n";
        $csvContent .= "\n";
        $csvContent .= "Gerado por: Sistema Ponto Sky\n";
        $csvContent .= "Contato: (27) 98829-2633\n";
        $csvContent .= "Website: " . request()->getSchemeAndHttpHost() . "\n";
        
        // Nome do arquivo mais profissional
        $filename = 'LEADS_PONTO_SKY_' . date('Y-m-d_H-i-s') . '.csv';
        
        return Response::make($csvContent, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0'
        ]);
    }
    
    /**
     * Formatar telefone para exibição profissional
     */
    private function formatPhone($phone)
    {
        if (!$phone) return 'NÃO INFORMADO';
        
        // Remove tudo que não é número
        $numbers = preg_replace('/\D/', '', $phone);
        
        // Formatar para (XX) XXXXX-XXXX
        if (strlen($numbers) == 11) {
            return '(' . substr($numbers, 0, 2) . ') ' . substr($numbers, 2, 5) . '-' . substr($numbers, 7);
        } elseif (strlen($numbers) == 10) {
            return '(' . substr($numbers, 0, 2) . ') ' . substr($numbers, 2, 4) . '-' . substr($numbers, 6);
        }
        
        return $phone; // Retorna original se não conseguir formatar
    }
    
    /**
     * Obter filtros aplicados para o relatório
     */
    private function getAppliedFilters($request)
    {
        $filters = [];
        
        if ($request->filled('interest')) {
            $filters[] = "Interesse: {$request->interest}";
        }
        
        if ($request->filled('city')) {
            $filters[] = "Cidade: {$request->city}";
        }
        
        if ($request->filled('device_type')) {
            $filters[] = "Dispositivo: {$request->device_type}";
        }
        
        if ($request->filled('date_from')) {
            $filters[] = "Data inicial: {$request->date_from}";
        }
        
        if ($request->filled('date_to')) {
            $filters[] = "Data final: {$request->date_to}";
        }
        
        if ($request->filled('search')) {
            $filters[] = "Busca: {$request->search}";
        }
        
        return empty($filters) ? 'Nenhum filtro aplicado' : implode(', ', $filters);
    }
    
    /**
     * Exportar leads para PDF
     */
    public function exportPdf(Request $request)
    {
        try {
        $query = Lead::query();
        
        // Aplicar os mesmos filtros da listagem
        if ($request->filled('interest')) {
            $query->where('interest', $request->interest);
        }
        
        if ($request->filled('city')) {
            $query->where('city', 'like', '%' . $request->city . '%');
        }
        
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }
        
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }
        
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('email', 'like', '%' . $search . '%')
                  ->orWhere('phone', 'like', '%' . $search . '%')
                  ->orWhere('message', 'like', '%' . $search . '%');
            });
        }
        
        $leads = $query->orderBy('created_at', 'desc')->get();
        
        // Formattar telefones
        foreach ($leads as $lead) {
            $lead->formatted_phone = $this->formatPhone($lead->phone);
        }
        
        // Preparar dados para o PDF
        $data = [
            'leads' => $leads,
            'total_leads' => $leads->count(),
            'export_date' => date('d/m/Y H:i:s'),
            'period' => $this->getPeriodText($request),
            'applied_filters' => $this->getAppliedFilters($request),
            'stats' => [
                'with_email' => $leads->whereNotNull('email')->where('email', '!=', '')->count(),
                'without_email' => $leads->count() - $leads->whereNotNull('email')->where('email', '!=', '')->count(),
                'mobile' => $leads->where('device_type', 'mobile')->count(),
                'desktop' => $leads->where('device_type', 'desktop')->count(),
            ]
        ];
        
        // Gerar PDF
        $pdf = Pdf::loadView('admin.leads.pdf', $data);
        $pdf->setPaper('A4', 'landscape');
        
        // Nome do arquivo
        $filename = 'RELATORIO_LEADS_PONTO_SKY_' . date('Y-m-d_H-i-s') . '.pdf';
        
        return $pdf->download($filename);
        } catch (\Exception $e) {
            \Log::error('Erro ao gerar PDF: ' . $e->getMessage());
            return response()->json(['error' => 'Erro ao gerar PDF: ' . $e->getMessage()], 500);
        }
    }
    
    /**
     * Obter texto do período para o relatório
     */
    private function getPeriodText($request)
    {
        if ($request->filled('date_from') && $request->filled('date_to')) {
            return 'De ' . date('d/m/Y', strtotime($request->date_from)) . ' até ' . date('d/m/Y', strtotime($request->date_to));
        } elseif ($request->filled('date_from')) {
            return 'A partir de ' . date('d/m/Y', strtotime($request->date_from));
        } elseif ($request->filled('date_to')) {
            return 'Até ' . date('d/m/Y', strtotime($request->date_to));
        }
        
        return 'Todos os períodos';
    }
}
