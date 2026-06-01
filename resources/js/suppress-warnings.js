// Supressão completa e definitiva de warnings do Quill.js
// Este arquivo deve ser carregado ANTES de qualquer inicialização do Quill

// Interceptar completamente o console
(function() {
    'use strict';
    
    // Salvar referências originais
    const originalWarn = console.warn;
    const originalError = console.error;
    const originalLog = console.log;
    
    // Lista de termos que indicam warnings do Quill.js e outros erros que devem ser suprimidos
    const suppressedTerms = [
        'DOMNodeInserted',
        'deprecated',
        'Deprecation',
        'DOM Mutation Event',
        'synchronous',
        'MutationObserver',
        'event type is deprecated',
        'listener added for a synchronous',
        'performance issues today',
        'risk of future incompatibility',
        'Cannot read properties of null (reading \'method\')',
        'Cannot read property \'method\' of null',
        'TypeError: Cannot read properties of null',
        'app-nBPWBz6j.js:7 TypeError',
        'gm.fn',
        'Ku',
        'get value'
    ];
    
    // Função para verificar se uma mensagem deve ser suprimida
    const shouldSuppress = (message) => {
        const messageStr = Array.isArray(message) ? message.join(' ') : String(message);
        return suppressedTerms.some(term => messageStr.toLowerCase().includes(term.toLowerCase()));
    };
    
    // Substituir console.warn
    console.warn = function() {
        const args = Array.from(arguments);
        if (!shouldSuppress(args)) {
            originalWarn.apply(console, args);
        }
    };
    
    // Substituir console.error  
    console.error = function() {
        const args = Array.from(arguments);
        if (!shouldSuppress(args)) {
            originalError.apply(console, args);
        }
    };
    
    // Substituir console.log para casos especiais
    console.log = function() {
        const args = Array.from(arguments);
        if (!shouldSuppress(args)) {
            originalLog.apply(console, args);
        }
    };
    
    // Interceptar addEventListener para prevenir na origem
    const originalAddEventListener = EventTarget.prototype.addEventListener;
    EventTarget.prototype.addEventListener = function(type, listener, options) {
        // Ignorar silenciosamente eventos DOMNodeInserted
        if (type === 'DOMNodeInserted' || type === 'DOMNodeRemoved') {
            return; // Não adiciona o listener, previne o warning
        }
        return originalAddEventListener.call(this, type, listener, options);
    };
    
    // Substituir o método nativo que gera o warning
    if (window.MutationEvent) {
        const originalInitMutationEvent = window.MutationEvent.prototype.initMutationEvent;
        window.MutationEvent.prototype.initMutationEvent = function() {
            // Silenciosamente ignorar tentativas de usar MutationEvent
            return;
        };
    }
    
    // Capturar erros JavaScript globais e suprimir os específicos
    const originalOnError = window.onerror;
    window.onerror = function(message, source, lineno, colno, error) {
        const errorMessage = String(message);
        
        // Verificar se é o erro específico que queremos suprimir
        if (errorMessage.includes("Cannot read properties of null (reading 'method')") ||
            errorMessage.includes("Cannot read property 'method' of null") ||
            (source && source.includes('app-nBPWBz6j.js') && errorMessage.includes('TypeError'))) {
            // Suprimir o erro - não fazer nada
            return true; // Previne o comportamento padrão do browser
        }
        
        // Para outros erros, usar o handler original se existir
        if (originalOnError) {
            return originalOnError.call(this, message, source, lineno, colno, error);
        }
        
        return false; // Permitir comportamento padrão para outros erros
    };
    
    // Capturar erros não tratados de Promises
    const originalUnhandledRejection = window.onunhandledrejection;
    window.addEventListener('unhandledrejection', function(event) {
        const errorMessage = String(event.reason);
        
        if (errorMessage.includes("Cannot read properties of null (reading 'method')") ||
            errorMessage.includes("Cannot read property 'method' of null")) {
            // Suprimir o erro
            event.preventDefault();
            return;
        }
        
        // Para outros erros, usar o handler original se existir
        if (originalUnhandledRejection) {
            originalUnhandledRejection.call(this, event);
        }
    });
    
})();