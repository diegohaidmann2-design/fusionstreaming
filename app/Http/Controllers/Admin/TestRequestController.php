<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\TestRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TestRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = TestRequest::with(['testLink'])
            ->orderBy('created_at', 'desc');

        // Filtros
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('test_type')) {
            $query->where('test_type', $request->test_type);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $testRequests = $query->paginate(20);

        return Inertia::render('Admin/TestRequests/Index', [
            'testRequests' => $testRequests,
            'filters' => $request->only(['status', 'test_type', 'search', 'date_from', 'date_to']),
            'stats' => [
                'total' => TestRequest::count(),
                'pending' => TestRequest::where('status', 'pending')->count(),
                'sent' => TestRequest::where('status', 'sent')->count(),
                'expired' => TestRequest::where('expires_at', '<', now())->count(),
            ]
        ]);
    }

    public function show(TestRequest $testRequest)
    {
        $testRequest->load(['testLink']);

        return Inertia::render('Admin/TestRequests/Show', [
            'testRequest' => $testRequest,
        ]);
    }

    public function destroy(TestRequest $testRequest)
    {
        $testRequest->delete();

        return redirect(route('admin.test-requests.index'))
            ->with('success', 'Solicitação de teste excluída com sucesso!');
    }
}
