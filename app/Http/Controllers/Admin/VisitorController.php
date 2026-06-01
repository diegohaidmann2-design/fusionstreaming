<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VisitorController extends Controller
{
    public function index(Request $request)
    {
        $query = Visitor::query();

        // Filtros por período
        if ($request->filled('period')) {
            switch ($request->period) {
                case 'today':
                    $query->whereDate('visited_at', today());
                    break;
                case 'week':
                    $query->where('visited_at', '>=', now()->subWeek());
                    break;
                case 'month':
                    $query->where('visited_at', '>=', now()->subMonth());
                    break;
            }
        }

        // Filtro por dispositivo
        if ($request->filled('device')) {
            $query->where('device_type', $request->device);
        }

        // Busca por IP ou localização
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('ip_address', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('state', 'like', "%{$search}%")
                  ->orWhere('country', 'like', "%{$search}%")
                  ->orWhere('page_visited', 'like', "%{$search}%");
            });
        }

        // Agrupar por IP para mostrar visitantes únicos
        $visitors = $query->selectRaw('
                ip_address,
                COUNT(*) as total_visits,
                MAX(visited_at) as last_visit,
                MIN(visited_at) as first_visit,
                city,
                state, 
                country,
                device_type,
                browser,
                os,
                GROUP_CONCAT(DISTINCT page_visited ORDER BY page_visited SEPARATOR \', \') as pages_visited
            ')
            ->groupBy('ip_address', 'city', 'state', 'country', 'device_type', 'browser', 'os')
            ->orderBy('last_visit', 'desc')
            ->paginate(20)
            ->withQueryString();

        // Estatísticas resumidas
        $stats = [
            'unique_today' => Visitor::whereDate('visited_at', today())->distinct('ip_address')->count(),
            'views_today' => Visitor::whereDate('visited_at', today())->count(),
            'views_week' => Visitor::where('visited_at', '>=', now()->subWeek())->count(),
            'views_month' => Visitor::where('visited_at', '>=', now()->subMonth())->count(),
            'unique_week' => Visitor::where('visited_at', '>=', now()->subWeek())->distinct('ip_address')->count(),
            'unique_month' => Visitor::where('visited_at', '>=', now()->subMonth())->distinct('ip_address')->count(),
            'top_pages' => Visitor::selectRaw('page_visited, COUNT(*) as count')
                ->groupBy('page_visited')
                ->orderBy('count', 'desc')
                ->limit(5)
                ->get(),
            'devices' => Visitor::selectRaw('device_type, COUNT(*) as count')
                ->groupBy('device_type')
                ->get(),
            'top_cities' => Visitor::selectRaw('city, country, COUNT(*) as count')
                ->groupBy('city', 'country')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
            'top_countries' => Visitor::selectRaw('country, COUNT(*) as count')
                ->groupBy('country')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return Inertia::render('Admin/Visitors', [
            'visitors' => $visitors,
            'stats' => $stats,
            'filters' => $request->only(['period', 'device', 'search'])
        ]);
    }

    public function show(Visitor $visitor)
    {
        return Inertia::render('Admin/Visitors/Show', [
            'visitor' => $visitor
        ]);
    }

    public function clearAll()
    {
        try {
            $totalVisitors = Visitor::count();
            Visitor::truncate(); // Limpa todas as visitas da tabela
            
            return back()->with('success', "Todos os {$totalVisitors} registros de visitantes foram removidos com sucesso!");
        } catch (\Exception $e) {
            return back()->with('error', 'Erro ao limpar dados de visitantes: ' . $e->getMessage());
        }
    }
}
