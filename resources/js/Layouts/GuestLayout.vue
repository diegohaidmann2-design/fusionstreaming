<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Link } from '@inertiajs/vue3';
</script>

<template>
    <!-- Background com gradiente similar ao site -->
    <div class="min-h-screen bg-gradient-to-br from-gray-900 via-red-900 to-black relative overflow-hidden">
        <!-- Padrão de fundo animado -->
        <div class="absolute inset-0 opacity-20">
            <div class="absolute top-20 left-20 w-72 h-72 bg-red-500 rounded-full mix-blend-multiply filter blur-xl animate-pulse"></div>
            <div class="absolute top-40 right-20 w-72 h-72 bg-red-600 rounded-full mix-blend-multiply filter blur-xl animate-pulse delay-1000"></div>
            <div class="absolute -bottom-32 left-40 w-72 h-72 bg-red-700 rounded-full mix-blend-multiply filter blur-xl animate-pulse delay-2000"></div>
        </div>

        <!-- Container principal -->
        <div class="relative z-10 flex min-h-screen items-center justify-center px-4 py-12">
            <div class="w-full max-w-md">
                <!-- Logo da Ponto Sky -->
                <div class="text-center mb-8">
                    <Link href="/" class="inline-block">
                        <img 
                            src="/images/ponto-sky-logo.webp" 
                            alt="Ponto Sky"
                            class="h-16 w-auto mx-auto mb-4 filter drop-shadow-lg hover:scale-105 transition-transform duration-300"
                            @error="$event.target.style.display='none'"
                        >
                    </Link>
                    <h1 class="text-3xl font-bold text-white mb-2">
                        Área Administrativa
                    </h1>
                    <p class="text-red-200">
                        Acesse seu painel de controle
                    </p>
                </div>

                <!-- Card de login -->
                <div class="bg-white/10 backdrop-blur-lg rounded-2xl shadow-2xl border border-white/20 p-8">
                    <!-- Efeito brilho interno -->
                    <div class="absolute inset-0 rounded-2xl bg-gradient-to-r from-transparent via-white/5 to-transparent opacity-50"></div>
                    
                    <div class="relative z-10">
                        <slot />
                    </div>
                </div>

                <!-- Link para voltar ao site -->
                <div class="text-center mt-6">
                    <Link 
                        href="/" 
                        class="inline-flex items-center text-red-200 hover:text-white transition-colors duration-300 group"
                    >
                        <svg class="w-4 h-4 mr-2 group-hover:-translate-x-1 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Voltar ao site
                    </Link>
                </div>

                <!-- Partículas flutuantes -->
                <div class="absolute inset-0 pointer-events-none">
                    <div class="particle absolute top-1/4 left-1/4 w-2 h-2 bg-red-400 rounded-full opacity-60 animate-float"></div>
                    <div class="particle absolute top-3/4 right-1/4 w-1 h-1 bg-red-300 rounded-full opacity-80 animate-float-delay"></div>
                    <div class="particle absolute top-1/2 left-3/4 w-3 h-3 bg-red-500 rounded-full opacity-40 animate-float-slow"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Estilos CSS personalizados -->
    <style scoped>
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(180deg); }
    }
    
    @keyframes float-delay {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-15px) rotate(-180deg); }
    }
    
    @keyframes float-slow {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-10px) rotate(90deg); }
    }
    
    .animate-float {
        animation: float 6s ease-in-out infinite;
    }
    
    .animate-float-delay {
        animation: float-delay 4s ease-in-out infinite 1s;
    }
    
    .animate-float-slow {
        animation: float-slow 8s ease-in-out infinite 2s;
    }
    </style>
</template>
