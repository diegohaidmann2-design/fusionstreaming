<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// SEO Routes
Route::get('/sitemap.xml', [\App\Http\Controllers\SitemapController::class, 'index'])->name('sitemap');
Route::get('/robots.txt', function () {
    $content = "# Robots.txt - IPTV Brasil - Fusion Streaming
# Otimizado para SEO IPTV 2025

User-agent: *
Crawl-delay: 1

# Permitir todas as páginas públicas para melhor indexação
Allow: /
Allow: /planos
Allow: /servicos
Allow: /contato
Allow: /blog
Allow: /blog/*
Allow: /images/
Allow: /favicon.svg
Allow: /manifest.json

# Bloquear painel administrativo e rotas internas
Disallow: /admin
Disallow: /admin/*
Disallow: /api/admin
Disallow: /api/admin/*
Disallow: /login
Disallow: /register
Disallow: /password
Disallow: /profile
Disallow: /dashboard

# Bloquear arquivos técnicos e de build
Disallow: /build/
Disallow: /storage/
Disallow: /.env
Disallow: /vendor/
Disallow: /node_modules/
Disallow: /*.json$
Disallow: /*.log$

# Configuração específica para Googlebot (mantém todas as regras acima)
User-agent: Googlebot
Crawl-delay: 0
Disallow: /admin
Disallow: /admin/*
Disallow: /api/admin
Disallow: /api/admin/*
Disallow: /login
Disallow: /register
Disallow: /password
Disallow: /profile
Disallow: /dashboard
Disallow: /build/
Disallow: /storage/
Disallow: /.env
Disallow: /vendor/
Disallow: /node_modules/

# Configuração para Bingbot (mantém todas as regras acima)
User-agent: Bingbot
Crawl-delay: 1
Disallow: /admin
Disallow: /admin/*
Disallow: /api/admin
Disallow: /api/admin/*
Disallow: /login
Disallow: /register
Disallow: /password
Disallow: /profile
Disallow: /dashboard
Disallow: /build/
Disallow: /storage/
Disallow: /.env
Disallow: /vendor/
Disallow: /node_modules/

# Sitemap XML
Sitemap: " . config('app.url') . "/sitemap.xml";

    return response($content, 200)->header('Content-Type', 'text/plain');
})->name('robots');

Route::get('/', function () {
    return Inertia::render('Home', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'seo' => [
            'title' => 'Fusion Streaming - Sua Plataforma Premium | +1700 Canais a partir de R$29,99',
            'description' => 'IPTV Brasil com teste grátis 6 horas! Melhor IPTV 2025 com +1700 canais, IPTV Smarters Pro, canais PPV Premium, filmes e séries. IPTV barato a partir de R$29,99. Assine já!',
            'keywords' => 'iptv, iptv brasil, iptv teste grátis, iptv 2025, iptv smarters pro, iptv player, teste iptv 6 horas, iptv gratis, app iptv, iptv barato, assinar iptv, iptv teste xciptv, iptv brasil 2025, melhor iptv, lista iptv, fusion streaming',
            'canonical' => url('/'),
            'og_image' => asset('images/fusioniptv-hero.jpg')
        ]
    ]);
})->name('home');

Route::get('/servicos', function () {
    // Gerar captcha matemático simples
    $num1 = rand(1, 10);
    $num2 = rand(1, 10);
    $captcha_answer = $num1 + $num2;
    
    // Armazenar resposta na sessão
    session(['reseller_captcha_answer' => $captcha_answer]);

    return Inertia::render('Servicos', [
        'seo' => [
            'title' => 'IPTV Player e Apps - IPTV Smarters Pro, Stream Player | Como Funciona',
            'description' => 'Conheça os melhores apps de IPTV: IPTV Smarters Pro, IPTV Player, Stream Player e aplicativos para Smart TV. Instalação fácil em todos os dispositivos. Suporte técnico especializado.',
            'keywords' => 'iptv player, iptv smarters pro, app iptv, aplicativo iptv, iptv stream player, iptv smart player, iptv pro player, app para assistir tv gratis, aplicativo de filmes gratis para tv, iptv smarters, baixar iptv',
            'canonical' => url('/servicos')
        ],
        'captcha' => [
            'question' => "$num1 + $num2 = ?",
            'num1' => $num1,
            'num2' => $num2
        ]
    ]);
})->name('servicos');

Route::get('/planos', function () {
    return Inertia::render('Planos', [
        'seo' => [
            'title' => 'Assinar IPTV - Planos a partir de R$ 10 Reais | IPTV Barato 2025',
            'description' => 'Assinar IPTV barato com o melhor preço! Planos de IPTV a partir de R$ 10,00 reais. IPTV Premium com +1700 canais, assinaturas IPTV flexíveis, canais PPV e suporte. Assine já!',
            'keywords' => 'assinar iptv, iptv barato, iptv 10 reais, iptv 10.00 reais, assinaturas iptv, iptv pago, iptv premium, iptv melhor preço, planos iptv, quanto custa iptv, iptv brasil assinar, iptv revenda',
            'canonical' => url('/planos')
        ]
    ]);
})->name('planos');

Route::get('/contato', [\App\Http\Controllers\ContactController::class, 'index'])->name('contato');
Route::post('/contato', [\App\Http\Controllers\ContactController::class, 'send'])->name('contato.send');

// Formulário de revendedor
Route::post('/seja-revendedor', [\App\Http\Controllers\ResellerController::class, 'store'])->name('reseller.store');

// API para gerar novo captcha
Route::post('/api/generate-captcha', function () {
    $num1 = rand(1, 10);
    $num2 = rand(1, 10);
    $captcha_answer = $num1 + $num2;
    
    // Armazenar resposta na sessão
    session(['reseller_captcha_answer' => $captcha_answer]);
    
    return response()->json([
        'question' => "$num1 + $num2 = ?",
        'num1' => $num1,
        'num2' => $num2
    ]);
})->name('api.generate-captcha');

Route::get('/chat', function () {
    return Inertia::render('Chat/Index');
})->name('chat');

// Test request route
Route::post('/test-request', [\App\Http\Controllers\TestController::class, 'store'])
    ->name('test.store')
    ->middleware(['test.rate.limit', 'device.fingerprint'])
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

// Captcha generation route
Route::get('/generate-captcha', function () {
    return response()->json(\App\Services\CaptchaService::generate());
})->name('captcha.generate');

// Public auth captcha refresh (login/register) — no CSRF (idempotent GET) but session-bound
Route::get('/auth/captcha/refresh', function () {
    return response()->json(\App\Services\CaptchaService::generate());
})->name('auth.captcha.refresh');

// Blog public routes
Route::prefix('blog')->name('blog.')->group(function () {
    Route::get('/', [\App\Http\Controllers\BlogController::class, 'index'])->name('index');
    Route::get('/search', [\App\Http\Controllers\BlogController::class, 'search'])->name('search');
    Route::get('/categoria/{category:slug}', [\App\Http\Controllers\BlogController::class, 'category'])->name('category');
    
    // Newsletter subscription - DEVE VIR ANTES da rota genérica {post}
    Route::post('/subscribe', [\App\Http\Controllers\BlogSubscriberController::class, 'store'])
        ->name('subscribe')
        ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
    
    // Rota genérica para posts - DEVE VIR POR ÚLTIMO
    Route::get('/{post:slug}', [\App\Http\Controllers\BlogController::class, 'show'])->name('show');
});

// Admin Panel Routes - Bloqueadas para SEO
Route::middleware(['auth', 'verified', \App\Http\Middleware\BlockAdminFromSEO::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', function () {
        return Inertia::render('Admin/Dashboard');
    })->name('dashboard');
    
    Route::get('/leads', function () {
        return Inertia::render('Admin/Leads');
    })->name('leads');
    
    Route::get('/leads/export-pdf', [App\Http\Controllers\Admin\LeadController::class, 'exportPdf'])->name('leads.export-pdf');
    
    Route::get('/visitors', [App\Http\Controllers\Admin\VisitorController::class, 'index'])->name('visitors');
    Route::get('/visitors/{visitor}', [App\Http\Controllers\Admin\VisitorController::class, 'show'])->name('visitors.show');
    Route::get('/visitor-detail/{ip}', [App\Http\Controllers\Admin\VisitorDetailController::class, 'show'])->name('visitor.detail');
    
    // Blog management routes
    Route::prefix('blog')->name('blog.')->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\BlogController::class, 'index'])->name('index');
        Route::get('/create', [App\Http\Controllers\Admin\BlogController::class, 'create'])->name('create');
        Route::post('/', [App\Http\Controllers\Admin\BlogController::class, 'store'])->name('store');
        Route::post('/bulk-action', [App\Http\Controllers\Admin\BlogController::class, 'bulkAction'])->name('bulkAction');
        
        // Category management routes (definidas ANTES das rotas de posts para evitar conflito)
        Route::prefix('categories')->name('categories.')->group(function () {
            Route::get('/', [App\Http\Controllers\Admin\BlogCategoryController::class, 'index'])->name('index');
            Route::get('/create', [App\Http\Controllers\Admin\BlogCategoryController::class, 'create'])->name('create');
            Route::post('/', [App\Http\Controllers\Admin\BlogCategoryController::class, 'store'])->name('store');
            Route::get('/{category}', [App\Http\Controllers\Admin\BlogCategoryController::class, 'show'])->name('show');
            Route::get('/{category}/edit', [App\Http\Controllers\Admin\BlogCategoryController::class, 'edit'])->name('edit');
            Route::put('/{category}', [App\Http\Controllers\Admin\BlogCategoryController::class, 'update'])->name('update');
            Route::delete('/{category}', [App\Http\Controllers\Admin\BlogCategoryController::class, 'destroy'])->name('destroy');
            Route::post('/bulk-action', [App\Http\Controllers\Admin\BlogCategoryController::class, 'bulkAction'])->name('bulkAction');
        });
        
        // Post management routes (definidas DEPOIS das rotas de categories)
        Route::get('/{post}', [App\Http\Controllers\Admin\BlogController::class, 'show'])->name('show');
        Route::get('/{post}/edit', [App\Http\Controllers\Admin\BlogController::class, 'edit'])->name('edit');
        Route::put('/{post}', [App\Http\Controllers\Admin\BlogController::class, 'update'])->name('update');
        Route::delete('/{post}', [App\Http\Controllers\Admin\BlogController::class, 'destroy'])->name('destroy');
    });
    
    // Blog Subscribers (Interessados Blog)
    Route::get('/blog-subscribers', [App\Http\Controllers\Admin\BlogSubscriberController::class, 'index'])->name('blog-subscribers.index');
    Route::delete('/blog-subscribers/{subscriber}', [App\Http\Controllers\Admin\BlogSubscriberController::class, 'destroy'])->name('blog-subscribers.destroy');
    Route::delete('/blog-subscribers-clear-all', [App\Http\Controllers\Admin\BlogSubscriberController::class, 'destroyAll'])
        ->name('blog-subscribers.destroyAll')
        ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);

    // Chat Sessions (Sessões de Chat Quiz)
    Route::get('/chat-sessions', [App\Http\Controllers\Admin\ChatSessionController::class, 'index'])->name('chat-sessions.index');
    Route::get('/chat-sessions/{chatSession}', [App\Http\Controllers\Admin\ChatSessionController::class, 'show'])->name('chat-sessions.show');
    Route::delete('/chat-sessions/{chatSession}', [App\Http\Controllers\Admin\ChatSessionController::class, 'destroy'])->name('chat-sessions.destroy');
    Route::delete('/chat-sessions-clear-all', [App\Http\Controllers\Admin\ChatSessionController::class, 'destroyAll'])
        ->name('chat-sessions.destroyAll');
    
    // DESATIVADO - FUNCIONALIDADE CRÍTICA REMOVIDA
    // PROBLEMA: Permitia modificação indevida do histórico de conversas (conversation_log)
    // O histórico deve ser IMUTÁVEL - apenas para consulta
    // 
    // Route::put('/chat-sessions/{chatSession}/messages/{messageIndex}', [App\Http\Controllers\Admin\ChatSessionController::class, 'updateMessage'])
    //     ->name('chat-sessions.messages.update');
    // Route::post('/chat-sessions/{chatSession}/messages', [App\Http\Controllers\Admin\ChatSessionController::class, 'addMessage'])
    //     ->name('chat-sessions.messages.store');
    // Route::delete('/chat-sessions/{chatSession}/messages/{messageIndex}', [App\Http\Controllers\Admin\ChatSessionController::class, 'deleteMessage'])
    //     ->name('chat-sessions.messages.destroy');
    
    // NOVA FUNCIONALIDADE SEGURA - BASE DE CONHECIMENTO DO CHATBOT
    Route::resource('knowledge-base', App\Http\Controllers\Admin\KnowledgeBaseController::class)->names('knowledge-base');
    Route::patch('knowledge-base/{knowledgeBase}/toggle', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'toggle'])->name('knowledge-base.toggle');
    Route::post('knowledge-base/bulk-action', [App\Http\Controllers\Admin\KnowledgeBaseController::class, 'bulkAction'])->name('knowledge-base.bulk-action');

    // Sistema de Configurações de E-mail
    Route::get('/email-settings', [App\Http\Controllers\Admin\EmailSettingController::class, 'index'])->name('email-settings.index');
    Route::post('/email-settings', [App\Http\Controllers\Admin\EmailSettingController::class, 'store'])->name('email-settings.store');
    Route::put('/email-settings/{emailSetting}', [App\Http\Controllers\Admin\EmailSettingController::class, 'update'])->name('email-settings.update');
    Route::post('/email-settings/test', [App\Http\Controllers\Admin\EmailSettingController::class, 'testEmail'])->name('email-settings.test');
    
    // Sistema de Contatos
    Route::get('/contacts', [App\Http\Controllers\Admin\ContactController::class, 'index'])->name('contacts.index');
    Route::get('/contacts/{contact}', [App\Http\Controllers\Admin\ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/contacts/{contact}', [App\Http\Controllers\Admin\ContactController::class, 'destroy'])->name('contacts.destroy');
    Route::delete('/contacts', [App\Http\Controllers\Admin\ContactController::class, 'destroyAll'])->name('contacts.destroyAll');
    
    // Sistema de Links de Teste
    Route::resource('/test-links', App\Http\Controllers\Admin\TestLinkController::class)->names('test-links');
    Route::post('/test-links/{testLink}/toggle-status', [App\Http\Controllers\Admin\TestLinkController::class, 'toggleStatus'])->name('test-links.toggle-status');
    Route::resource('/test-requests', App\Http\Controllers\Admin\TestRequestController::class)->names('test-requests')->only(['index', 'show', 'destroy']);
    
    // Sistema de Relatórios de Teste
    Route::get('/test-reports', [App\Http\Controllers\Admin\TestReportController::class, 'index'])->name('test-reports.index');
    Route::get('/test-reports/export', [App\Http\Controllers\Admin\TestReportController::class, 'export'])->name('test-reports.export');
    
    // Sistema de Templates de E-mail
    Route::resource('/test-templates', App\Http\Controllers\Admin\TestTemplateController::class)->names('test-templates');
    Route::post('/test-templates/{testTemplate}/preview', [App\Http\Controllers\Admin\TestTemplateController::class, 'preview'])->name('test-templates.preview');
    Route::post('/test-templates/{testTemplate}/duplicate', [App\Http\Controllers\Admin\TestTemplateController::class, 'duplicate'])->name('test-templates.duplicate');
});

// API Routes for Admin Panel - Bloqueadas para SEO
Route::middleware(['auth', \App\Http\Middleware\BlockAdminFromSEO::class])->prefix('api/admin')->name('api.admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);
    
    // Lead management - specific routes first to avoid conflicts
    Route::delete('/bulk-destroy-leads', [App\Http\Controllers\Admin\LeadController::class, 'destroyAll'])
        ->name('leads.destroyAll')
        ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
    Route::get('/leads/export', [App\Http\Controllers\Admin\LeadController::class, 'export'])->name('leads.export');
    Route::resource('/leads', App\Http\Controllers\Admin\LeadController::class)->except(['create', 'edit']);
    
    // Visitor management - specific routes first
    Route::delete('/clear-all-visitors', [App\Http\Controllers\Admin\VisitorController::class, 'clearAll'])
        ->name('visitors.clearAll')
        ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class]);
    Route::resource('/visitors', App\Http\Controllers\Admin\VisitorController::class)->only(['index', 'show']);
    Route::resource('/blog/posts', App\Http\Controllers\Admin\BlogPostController::class);
    Route::resource('/blog/categories', App\Http\Controllers\Admin\BlogCategoryController::class);
});

// Redirect dashboard to admin panel
Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
