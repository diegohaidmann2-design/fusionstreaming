// Utilitários para trabalhar com rotas de forma mais segura

/**
 * Helper seguro para gerar rotas - evita erros do Ziggy
 */
export function safeRoute(name, params = {}) {
    try {
        return route(name, params);
    } catch (error) {
        console.warn(`⚠️ Rota '${name}' não encontrada. Verifique se as rotas Ziggy estão atualizadas.`);
        // Fallback para URL manual baseada no nome da rota
        return generateFallbackUrl(name, params);
    }
}

/**
 * Verifica se uma rota existe antes de usá-la
 */
export function routeExists(name) {
    try {
        route(name);
        return true;
    } catch (error) {
        return false;
    }
}

/**
 * Gera URL de fallback quando Ziggy falha
 */
function generateFallbackUrl(name, params = {}) {
    const routeMap = {
        'admin.dashboard': '/admin',
        'admin.leads': '/admin/leads',
        'admin.visitors': '/admin/visitors',
        'admin.blog.index': '/admin/blog',
        'admin.blog.create': '/admin/blog/create',
        'home': '/',
        'servicos': '/servicos',
        'planos': '/planos',
        'contato': '/contato',
        'blog.index': '/blog',
    };
    
    return routeMap[name] || '/';
}

/**
 * Helper para verificar se estamos na rota atual
 */
export function isCurrentRoute(routeName) {
    try {
        return route().current(routeName);
    } catch (error) {
        // Fallback usando window.location
        const currentPath = window.location.pathname;
        const routeMap = {
            'admin.dashboard': ['/admin', '/admin/'],
            'admin.leads': ['/admin/leads'],
            'admin.visitors': ['/admin/visitors'],
            'admin.blog*': ['/admin/blog'],
            'home': ['/'],
            'servicos': ['/servicos'],
            'planos': ['/planos'],
            'contato': ['/contato'],
            'blog*': ['/blog'],
        };
        
        const paths = routeMap[routeName] || [];
        return paths.some(path => currentPath.startsWith(path));
    }
}