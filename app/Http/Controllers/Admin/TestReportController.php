<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestRequest;
use App\Models\TestLink;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class TestReportController extends Controller
{
    public function index(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');
        
        // Ajustar para incluir o dia completo
        $dateFromStart = $dateFrom . ' 00:00:00';
        $dateToEnd = $dateTo . ' 23:59:59';
        
        // Estatísticas gerais
        $stats = [
            'total_requests' => TestRequest::whereBetween('created_at', [$dateFromStart, $dateToEnd])->count(),
            'unique_ips' => TestRequest::whereBetween('created_at', [$dateFromStart, $dateToEnd])
                ->distinct('ip_address')->count(),
            'conversion_rate' => $this->getConversionRate($dateFromStart, $dateToEnd),
            'avg_requests_per_day' => $this->getAvgRequestsPerDay($dateFromStart, $dateToEnd),
        ];

        // Relatório por tipo de teste
        $testTypeStats = TestRequest::select('test_type', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->groupBy('test_type')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->test_type => $item->total];
            });

        // Top IPs
        $topIps = TestRequest::select('ip_address', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->groupBy('ip_address')
            ->orderBy('total', 'desc')
            ->limit(10)
            ->get();

        // Relatório por período (últimos 30 dias)
        $dailyStats = TestRequest::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('COUNT(*) as requests'),
                DB::raw('COUNT(DISTINCT ip_address) as unique_ips')
            )
            ->whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Links mais utilizados
        $topLinks = TestLink::with('testRequests')
            ->withCount(['testRequests' => function($query) use ($dateFromStart, $dateToEnd) {
                $query->whereBetween('created_at', [$dateFromStart, $dateToEnd]);
            }])
            ->orderBy('test_requests_count', 'desc')
            ->limit(10)
            ->get();

        // Relatório por status
        $statusStats = TestRequest::select('status', DB::raw('count(*) as total'))
            ->whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->groupBy('status')
            ->get()
            ->mapWithKeys(function ($item) {
                return [$item->status => $item->total];
            });

        return Inertia::render('Admin/TestReports/Index', [
            'stats' => $stats,
            'testTypeStats' => $testTypeStats,
            'topIps' => $topIps,
            'dailyStats' => $dailyStats,
            'topLinks' => $topLinks,
            'statusStats' => $statusStats,
            'filters' => [
                'date_from' => $dateFrom,
                'date_to' => $dateTo,
            ]
        ]);
    }

    public function export(Request $request)
    {
        $dateFrom = $request->date_from ?? now()->subDays(30)->format('Y-m-d');
        $dateTo = $request->date_to ?? now()->format('Y-m-d');
        
        // Ajustar para incluir o dia completo
        $dateFromStart = $dateFrom . ' 00:00:00';
        $dateToEnd = $dateTo . ' 23:59:59';
        
        $requests = TestRequest::with(['testLink'])
            ->whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->orderBy('created_at', 'desc')
            ->get();

        $csvContent = "Data,Nome,Telefone,Email,Tipo,Link,Status,IP,Enviado em,Expira em\n";
        
        foreach ($requests as $request) {
            $csvContent .= sprintf(
                "%s,%s,%s,%s,%s,%s,%s,%s,%s,%s\n",
                $request->created_at->format('d/m/Y H:i'),
                '"' . str_replace('"', '""', $request->name) . '"',
                $request->phone,
                $request->email ?? '',
                $request->test_type === 'com_adulto' ? 'Com Adulto' : 'Sem Adulto',
                $request->testLink ? '"' . str_replace('"', '""', $request->testLink->name) . '"' : '',
                $request->status,
                $request->ip_address,
                $request->sent_at ? $request->sent_at->format('d/m/Y H:i') : '',
                $request->expires_at ? $request->expires_at->format('d/m/Y H:i') : ''
            );
        }

        $filename = 'relatorio_testes_' . $dateFrom . '_' . $dateTo . '.csv';
        
        return response($csvContent)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Expires', '0');
    }

    private function getConversionRate($dateFromStart, $dateToEnd)
    {
        $total = TestRequest::whereBetween('created_at', [$dateFromStart, $dateToEnd])->count();
        $sent = TestRequest::whereBetween('created_at', [$dateFromStart, $dateToEnd])
            ->where('status', 'sent')->count();
        
        return $total > 0 ? round(($sent / $total) * 100, 2) : 0;
    }

    private function getAvgRequestsPerDay($dateFromStart, $dateToEnd)
    {
        $total = TestRequest::whereBetween('created_at', [$dateFromStart, $dateToEnd])->count();
        $days = \Carbon\Carbon::parse($dateFromStart)->diffInDays(\Carbon\Carbon::parse($dateToEnd)) + 1;
        
        return $days > 0 ? round($total / $days, 2) : 0;
    }
}