<template>
    <AdminLayout title="Gerenciar Contatos">
        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
            <div class="py-8">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <!-- Header -->
                    <div class="md:flex md:items-center md:justify-between mb-8">
                        <div class="flex-1 min-w-0">
                            <h2 class="text-2xl font-bold leading-7 text-gray-900 dark:text-white sm:text-3xl sm:truncate">
                                📞 Contatos do Site
                            </h2>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Gerencie todos os contatos recebidos através do formulário do site
                            </p>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                        <StatsCard 
                            title="Total" 
                            :value="stats.total" 
                            icon="📊" 
                            color="blue"
                        />
                        <StatsCard 
                            title="Hoje" 
                            :value="stats.today" 
                            icon="📅" 
                            color="green"
                        />
                        <StatsCard 
                            title="Esta Semana" 
                            :value="stats.this_week" 
                            icon="📈" 
                            color="yellow"
                        />
                        <StatsCard 
                            title="Este Mês" 
                            :value="stats.this_month" 
                            icon="📆" 
                            color="purple"
                        />
                    </div>

                    <!-- Filters and Actions -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg mb-6">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <form @submit.prevent="submitFilters" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Buscar (Nome/Email)
                                    </label>
                                    <input
                                        v-model="form.search"
                                        type="text"
                                        placeholder="Digite para buscar..."
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Data Início
                                    </label>
                                    <input
                                        v-model="form.date_from"
                                        type="date"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Data Fim
                                    </label>
                                    <input
                                        v-model="form.date_to"
                                        type="date"
                                        class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-white"
                                    />
                                </div>
                                <div class="flex items-end space-x-2">
                                    <button
                                        type="submit"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500"
                                    >
                                        🔍 Filtrar
                                    </button>
                                    <button
                                        @click="clearFilters"
                                        type="button"
                                        class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700"
                                    >
                                        🗑️ Limpar
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Bulk Actions -->
                        <div class="px-6 py-3 bg-gray-50 dark:bg-gray-700 flex justify-between items-center">
                            <span class="text-sm text-gray-600 dark:text-gray-300">
                                {{ contacts.total }} contato(s) encontrado(s)
                            </span>
                            <button
                                @click="confirmDeleteAll"
                                class="px-4 py-2 bg-red-600 text-white text-sm rounded-md hover:bg-red-700 focus:ring-2 focus:ring-red-500"
                            >
                                🗑️ Deletar Todos
                            </button>
                        </div>
                    </div>

                    <!-- Contacts Table -->
                    <div class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Contato
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Mensagem
                                        </th>
                                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Data
                                        </th>
                                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                            Ações
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                                    <tr v-for="contact in contacts.data" :key="contact.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0 h-10 w-10">
                                                    <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center">
                                                        <span class="text-white font-semibold">{{ contact.name.charAt(0).toUpperCase() }}</span>
                                                    </div>
                                                </div>
                                                <div class="ml-4">
                                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                        {{ contact.name }}
                                                    </div>
                                                    <div class="text-sm text-gray-500 dark:text-gray-400">
                                                        {{ contact.email }}
                                                    </div>
                                                    <div class="text-xs text-gray-400 dark:text-gray-500" v-if="contact.city">
                                                        📍 {{ contact.city }}
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-900 dark:text-white max-w-xs truncate">
                                                {{ contact.message.replace('Contato via formulário do site:\n\n', '') }}
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                                            {{ new Date(contact.created_at).toLocaleDateString('pt-BR') }}
                                            <br>
                                            <span class="text-xs">{{ new Date(contact.created_at).toLocaleTimeString('pt-BR') }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <Link 
                                                :href="route('admin.contacts.show', contact.id)"
                                                class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300 mr-3"
                                            >
                                                👁️ Ver
                                            </Link>
                                            <button
                                                @click="confirmDelete(contact)"
                                                class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                            >
                                                🗑️ Deletar
                                            </button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="px-6 py-3 border-t border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div class="text-sm text-gray-500 dark:text-gray-400">
                                    Mostrando {{ contacts.from }} a {{ contacts.to }} de {{ contacts.total }} contatos
                                </div>
                                <div class="flex space-x-2">
                                    <Link 
                                        v-if="contacts.prev_page_url" 
                                        :href="contacts.prev_page_url"
                                        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                                    >
                                        ← Anterior
                                    </Link>
                                    <Link 
                                        v-if="contacts.next_page_url" 
                                        :href="contacts.next_page_url"
                                        class="px-3 py-1 bg-blue-600 text-white rounded hover:bg-blue-700"
                                    >
                                        Próximo →
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/Admin/StatsCard.vue'

const props = defineProps({
    contacts: Object,
    stats: Object,
    filters: Object
})

// Form filters
const form = reactive({
    search: props.filters.search || '',
    date_from: props.filters.date_from || '',
    date_to: props.filters.date_to || ''
})

// Submit filters
const submitFilters = () => {
    router.get(route('admin.contacts.index'), form, {
        preserveState: true,
        replace: true
    })
}

// Clear filters
const clearFilters = () => {
    form.search = ''
    form.date_from = ''
    form.date_to = ''
    router.get(route('admin.contacts.index'), {}, {
        preserveState: true,
        replace: true
    })
}

// Delete single contact
const confirmDelete = (contact) => {
    if (confirm(`Tem certeza que deseja deletar o contato de ${contact.name}?`)) {
        router.delete(route('admin.contacts.destroy', contact.id), {
            onSuccess: () => {
                // Refresh page
            }
        })
    }
}

// Delete all contacts
const confirmDeleteAll = () => {
    if (confirm('🚨 ATENÇÃO: Tem certeza que deseja deletar TODOS os contatos? Esta ação não pode ser desfeita!')) {
        router.delete(route('admin.contacts.destroyAll'), {
            onSuccess: () => {
                location.reload()
            }
        })
    }
}
</script>