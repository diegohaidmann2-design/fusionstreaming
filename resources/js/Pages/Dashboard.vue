<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { onMounted } from 'vue';

onMounted(() => {
    setTimeout(() => {
        window.location.href = '/admin';
    }, 1000);
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden rounded-2xl font-inter" style="background: linear-gradient(160deg,#18181b 0%,#0a0a0c 100%); border:1px solid rgba(239,68,68,0.25);">
                    <div class="p-10 text-center" data-testid="dashboard-redirect">
                        <div class="icon-badge icon-badge--round mx-auto mb-6" style="width:64px;height:64px;">
                            <i class="fas fa-cog fa-spin text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold text-white mb-3">Bem-vindo ao painel de controle!</h3>
                        <p class="text-white/60 mb-6 max-w-lg mx-auto">
                            Acesse o painel administrativo completo para gerenciar leads, visitantes e conteúdo do blog.
                        </p>
                        <div class="text-red-400 font-medium">
                            <i class="fas fa-spinner fa-spin mr-2"></i> Redirecionando para o painel administrativo...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
