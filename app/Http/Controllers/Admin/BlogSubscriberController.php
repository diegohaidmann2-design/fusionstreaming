<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogSubscriber;
use Illuminate\Http\Request;
use Inertia\Inertia;

class BlogSubscriberController extends Controller
{
    public function index(Request $request)
    {
        $query = BlogSubscriber::query()
            ->with('blogPost')
            ->orderBy('created_at', 'desc');

        // Busca por título do post, WhatsApp ou e-mail
        if ($request->filled('search')) {
            $searchTerm = $request->search;
            $query->where(function ($q) use ($searchTerm) {
                $q->where('post_title', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('whatsapp', 'LIKE', "%{$searchTerm}%")
                  ->orWhere('email', 'LIKE', "%{$searchTerm}%");
            });
        }

        $subscribers = $query->paginate(15);

        return Inertia::render('Admin/BlogSubscribers/Index', [
            'subscribers' => $subscribers,
            'search' => $request->search,
            'totalSubscribers' => BlogSubscriber::count(),
        ]);
    }

    public function destroy(BlogSubscriber $subscriber)
    {
        $subscriber->delete();

        return back()->with('success', 'Inscrição removida com sucesso.');
    }

    public function destroyAll()
    {
        $count = BlogSubscriber::count();
        BlogSubscriber::truncate();

        return back()->with('success', "Todas as {$count} inscrições foram removidas.");
    }
}