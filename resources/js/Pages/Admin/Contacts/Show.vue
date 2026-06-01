<template>
    <AdminLayout title="Detalhes do Contato">
        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
            <div class="py-8">
                <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Header -->
                    <div class="mb-8">
                        <Link
                            :href="route('admin.contacts.index')"
                            class="inline-flex items-center text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300 mb-4"
                        >
                            ← Voltar para Contatos
                        </Link>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            📞 Contato de {{ contact.name }}
                        </h1>
                        <p class="mt-2 text-gray-600 dark:text-gray-400">
                            Recebido em {{ new Date(contact.created_at).toLocaleDateString('pt-BR') }} às {{ new Date(contact.created_at).toLocaleTimeString('pt-BR') }}
                        </p>
                    </div>

                    <!-- Contact Details -->
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
                        <div class="px-6 py-4 bg-blue-50 dark:bg-blue-900/20 border-b border-gray-200 dark:border-gray-700">
                            <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                📋 Informações do Contato
                            </h2>
                        </div>
                        
                        <div class="p-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                                <!-- Nome -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        👤 Nome
                                    </label>
                                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                        <p class="text-gray-900 dark:text-white font-medium">{{ contact.name }}</p>
                                    </div>
                                </div>

                                <!-- Email -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        📧 E-mail
                                    </label>
                                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                        <a 
                                            :href="`mailto:${contact.email}`" 
                                            class="text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                            {{ contact.email }}
                                        </a>
                                    </div>
                                </div>

                                <!-- Cidade -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        📍 Cidade
                                    </label>
                                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                        <p class="text-gray-900 dark:text-white">{{ contact.city || 'Não informado' }}</p>
                                    </div>
                                </div>

                                <!-- Interesse -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        🎯 Interesse
                                    </label>
                                    <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                        <p class="text-gray-900 dark:text-white">{{ contact.interest || 'Contato Geral' }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- Mensagem -->
                            <div class="mb-8">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    💬 Mensagem
                                </label>
                                <div class="p-4 bg-gray-50 dark:bg-gray-700 rounded-md border">
                                    <p class="text-gray-900 dark:text-white whitespace-pre-wrap">{{ contact.message.replace('Contato via formulário do site:\n\n', '') }}</p>
                                </div>
                            </div>

                            <!-- Informações Técnicas -->
                            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                                <h3 class="text-md font-semibold text-gray-900 dark:text-white mb-4">
                                    🔧 Informações Técnicas
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            📱 Dispositivo
                                        </label>
                                        <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                            <p class="text-gray-900 dark:text-white text-sm">{{ contact.device_type || 'Não identificado' }}</p>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            🌐 IP Address
                                        </label>
                                        <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                            <p class="text-gray-900 dark:text-white text-sm">{{ contact.ip_address || 'Não disponível' }}</p>
                                        </div>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            📅 Data/Hora
                                        </label>
                                        <div class="p-3 bg-gray-50 dark:bg-gray-700 rounded-md">
                                            <p class="text-gray-900 dark:text-white text-sm">
                                                {{ new Date(contact.created_at).toLocaleDateString('pt-BR') }}<br>
                                                {{ new Date(contact.created_at).toLocaleTimeString('pt-BR') }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-700 flex justify-between items-center">
                            <div class="flex space-x-3">
                                <a
                                    :href="`mailto:${contact.email}?subject=Re: Contato via site - ${contact.name}&body=Olá ${contact.name},%0D%0A%0D%0AObrigado pelo seu contato através do nosso site.%0D%0A%0D%0AEm relação à sua mensagem:%0D%0A${contact.message.replace('Contato via formulário do site:\\n\\n', '').replace(/\\n/g, '%0D%0A')}%0D%0A%0D%0AAtenciosamente,%0D%0AEquipe Fusion Streaming`"
                                    class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500"
                                >
                                    📧 Responder por E-mail
                                </a>
                            </div>
                            
                            <button
                                @click="confirmDelete"
                                class="inline-flex items-center px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500"
                            >
                                🗑️ Deletar Contato
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
    contact: Object
})

// Delete contact
const confirmDelete = () => {
    if (confirm(`Tem certeza que deseja deletar o contato de ${props.contact.name}?`)) {
        router.delete(route('admin.contacts.destroy', props.contact.id), {
            onSuccess: () => {
                router.visit(route('admin.contacts.index'))
            }
        })
    }
}
</script>