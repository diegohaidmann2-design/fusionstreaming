<template>
    <section class="seo-content-section">
        <div class="container mx-auto px-4 py-12">
            <div class="max-w-5xl mx-auto">
                <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-100 mb-6">
                    {{ title || 'IPTV Brasil 2025 - A Melhor Experiência em Streaming' }}
                </h2>
                
                <div class="text-gray-600 dark:text-gray-300 space-y-4 leading-relaxed">
                    <p v-if="content">{{ content }}</p>
                    
                    <template v-else>
                        <p>
                            Descubra a revolução do <strong>IPTV Brasil</strong> e transforme sua forma de assistir TV. 
                            Com o melhor serviço de <strong>IPTV 2025</strong>, você tem acesso a mais de 1700 canais, 
                            incluindo esportes, filmes, séries e canais ao vivo em qualidade HD e 4K. Oferecemos 
                            <strong>teste IPTV grátis</strong> de 6 horas para você experimentar antes de assinar.
                        </p>
                        
                        <p>
                            Nossa plataforma é compatível com os principais aplicativos: <strong>IPTV Smarters Pro</strong>, 
                            <strong>IPTV Player</strong>, <strong>IPTV Stream Player</strong> e diversos outros apps de IPTV. 
                            Funciona em Smart TV, celular, tablet, TV Box e computador. A instalação é simples e nosso 
                            suporte técnico está sempre disponível para ajudar.
                        </p>
                        
                        <p>
                            Com planos acessíveis a partir de <strong>R$ 10 reais</strong>, oferecemos o 
                            <strong>IPTV mais barato</strong> do mercado sem comprometer a qualidade. Nossas 
                            <strong>assinaturas IPTV</strong> são flexíveis e incluem canais premium, PPV, e conteúdo 
                            on-demand. Assine já e aproveite o melhor entretenimento digital!
                        </p>
                    </template>
                </div>
                
                <div v-if="showLinks" class="mt-8 flex flex-wrap gap-4">
                    <Link 
                        v-for="link in links" 
                        :key="link.url"
                        :href="link.url" 
                        class="inline-flex items-center text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300 font-medium transition-colors"
                    >
                        {{ link.text }}
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </Link>
                </div>
                
                <div v-if="showKeywords" class="mt-8 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <p class="text-sm text-gray-500 dark:text-gray-400">
                        <strong>Palavras-chave:</strong> {{ keywords }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    title: {
        type: String,
        default: null
    },
    content: {
        type: String,
        default: null
    },
    showLinks: {
        type: Boolean,
        default: true
    },
    showKeywords: {
        type: Boolean,
        default: false
    },
    customLinks: {
        type: Array,
        default: null
    }
});

const links = computed(() => {
    if (props.customLinks) {
        return props.customLinks;
    }
    
    return [
        { text: 'Ver Planos IPTV', url: '/planos' },
        { text: 'Teste Grátis 6 Horas', url: '/contato' },
        { text: 'Como Funciona', url: '/servicos' },
        { text: 'Blog IPTV', url: '/blog' }
    ];
});

const keywords = 'IPTV, IPTV Brasil, IPTV Teste Grátis, IPTV 2025, IPTV Smarters Pro, Assinar IPTV, IPTV Barato, IPTV Player, Lista IPTV';
</script>

<style scoped>
.seo-content-section {
    background: linear-gradient(to bottom, transparent 0%, rgba(0,0,0,0.02) 100%);
}

.dark .seo-content-section {
    background: linear-gradient(to bottom, transparent 0%, rgba(255,255,255,0.02) 100%);
}
</style>
