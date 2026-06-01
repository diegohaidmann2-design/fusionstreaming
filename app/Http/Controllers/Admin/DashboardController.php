<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Lead;
use App\Models\Visitor;
use App\Models\BlogPost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total counts
        $totalLeads = Lead::count();
        $totalVisitors = Visitor::count();
        $totalPosts = BlogPost::count();
        
        // Today's stats
        $todayLeads = Lead::whereDate('created_at', today())->count();
        $todayVisitors = Visitor::whereDate('visited_at', today())->count();
        
        // This month's stats
        $monthLeads = Lead::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $monthVisitors = Visitor::whereMonth('visited_at', now()->month)
            ->whereYear('visited_at', now()->year)
            ->count();
            
        // Conversion rate
        $conversionRate = $totalVisitors > 0 ? round(($totalLeads / $totalVisitors) * 100, 2) : 0;
        
        // Leads by state
        $leadsByState = Lead::select('state', DB::raw('count(*) as count'))
            ->whereNotNull('state')
            ->groupBy('state')
            ->orderBy('count', 'desc')
            ->get();
            
        // Visitors by device type
        $visitorsByDevice = Visitor::select('device_type', DB::raw('count(*) as count'))
            ->groupBy('device_type')
            ->get();
            
        // Recent leads (last 7 days)
        $recentLeads = Lead::with([])
            ->where('created_at', '>=', now()->subDays(7))
            ->orderBy('created_at', 'desc')
            ->take(10)
            ->get();
            
        // Daily visitors for the last 30 days
        $dailyVisitors = Visitor::select(
                DB::raw('DATE(visited_at) as date'),
                DB::raw('count(*) as count')
            )
            ->where('visited_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        return response()->json([
            'stats' => [
                'total_leads' => $totalLeads,
                'total_visitors' => $totalVisitors,
                'total_posts' => $totalPosts,
                'today_leads' => $todayLeads,
                'today_visitors' => $todayVisitors,
                'month_leads' => $monthLeads,
                'month_visitors' => $monthVisitors,
                'conversion_rate' => $conversionRate,
            ],
            'charts' => [
                'leads_by_state' => $leadsByState,
                'visitors_by_device' => $visitorsByDevice,
                'daily_visitors' => $dailyVisitors,
            ],
            'recent_leads' => $recentLeads,
        ]);
    }
}
