<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Inertia\Inertia;

class VisitorDetailController extends Controller
{
    public function show(Request $request, $ip)
    {
        // Buscar todos os acessos deste IP
        $visits = Visitor::where('ip_address', $ip)
            ->orderBy('visited_at', 'desc')
            ->paginate(50);

        // Estatísticas deste visitante
        $stats = [
            'total_visits' => Visitor::where('ip_address', $ip)->count(),
            'first_visit' => Visitor::where('ip_address', $ip)->min('visited_at'),
            'last_visit' => Visitor::where('ip_address', $ip)->max('visited_at'),
            'unique_pages' => Visitor::where('ip_address', $ip)->distinct('page_visited')->count(),
            'pages_count' => Visitor::where('ip_address', $ip)
                ->selectRaw('page_visited, COUNT(*) as count')
                ->groupBy('page_visited')
                ->orderBy('count', 'desc')
                ->get(),
        ];

        return Inertia::render('Admin/VisitorDetail', [
            'visits' => $visits,
            'stats' => $stats,
            'ip_address' => $ip
        ]);
    }
}