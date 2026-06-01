<template>
    <Head title="Interessados Blog - Painel Administrativo" />
    
    <AdminLayout>
        <div class="p-6">
            <!-- Header -->
            <div class="mb-8">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            Interessados Blog
                        </h1>
                        <p class="mt-1 text-gray-600 dark:text-gray-400">
                            Gerencie inscrições para receber atualizações via WhatsApp
                        </p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">
                            {{ totalSubscribers }}
                        </div>
                        <div class="text-sm text-gray-600 dark:text-gray-400">
                            Total de Inscrições
                        </div>
                    </div>
                </div>
            </div>

            <!-- Search and Actions -->
            <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <!-- Search -->
                <div class="relative flex-1 max-w-md">
                    <input 
                        v-model="searchQuery"
                        type="text" 
                        placeholder="Buscar por post, WhatsApp ou e-mail..."
                        class="w-full pl-10 pr-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                    />
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Clear All Button -->
                <button 
                    v-if="totalSubscribers > 0"
                    @click="showClearAllModal = true"
                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 flex items-center"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                    </svg>
                    Limpar Todos
                </button>
            </div>

            <!-- Subscribers Table -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-900">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Post
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    WhatsApp
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    E-mail
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Data de Cadastro
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                                    Ações
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                            <tr 
                                v-for="subscriber in subscribers.data" 
                                :key="subscriber.id"
                                class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200"
                            >
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ subscriber.post_title }}
                                    </div>
                                    <div v-if="subscriber.blog_post" class="text-xs text-gray-500 dark:text-gray-400">
                                        ID: {{ subscriber.blog_post_id }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-green-600" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.507"/>
                                        </svg>
                                        <span class="text-sm text-gray-900 dark:text-white">
                                            {{ formatWhatsApp(subscriber.whatsapp) }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                        </svg>
                                        <span class="text-sm text-gray-900 dark:text-white">
                                            {{ subscriber.email }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ formatDate(subscriber.created_at) }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button 
                                        @click="showDeleteModalFor(subscriber)"
                                        class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300 transition-colors duration-200"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="subscribers.data.length === 0" class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2M4 13h2m13-4H7"></path>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">
                        Nenhuma inscrição encontrada
                    </h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ searchQuery ? 'Tente ajustar sua busca.' : 'Ainda não há inscrições para o blog.' }}
                    </p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="subscribers.last_page > 1" class="mt-6">
                <nav class="flex items-center justify-between">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <Link 
                            v-if="subscribers.prev_page_url"
                            :href="subscribers.prev_page_url"
                            class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700"
                        >
                            Anterior
                        </Link>
                        <Link 
                            v-if="subscribers.next_page_url"
                            :href="subscribers.next_page_url"
                            class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700"
                        >
                            Próxima
                        </Link>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Mostrando
                                <span class="font-medium">{{ subscribers.from || 0 }}</span>
                                até
                                <span class="font-medium">{{ subscribers.to || 0 }}</span>
                                de
                                <span class="font-medium">{{ subscribers.total }}</span>
                                resultados
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <Link 
                                    v-if="subscribers.prev_page_url"
                                    :href="subscribers.prev_page_url"
                                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                >
                                    <span class="sr-only">Anterior</span>
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </Link>
                                <span class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ subscribers.current_page }} / {{ subscribers.last_page }}
                                </span>
                                <Link 
                                    v-if="subscribers.next_page_url"
                                    :href="subscribers.next_page_url"
                                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700"
                                >
                                    <span class="sr-only">Próxima</span>
                                    <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd" />
                                    </svg>
                                </Link>
                            </nav>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <!-- Success Toast -->
        <Transition
            enter-active-class="transition ease-out duration-300"
            enter-from-class="opacity-0 translate-y-2"
            enter-to-class="opacity-100 translate-y-0"
            leave-active-class="transition ease-in duration-200"
            leave-from-class="opacity-100 translate-y-0"
            leave-to-class="opacity-0 translate-y-2"
        >
            <div 
                v-if="showSuccessToast" 
                class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center"
            >
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                {{ successMessage }}
            </div>
        </Transition>

        <!-- Delete Modal -->
        <Modal :show="showDeleteModal" @close="closeDeleteModal">
            <div class="p-6">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 dark:bg-red-900 rounded-full mb-4">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                        Confirmar Exclusão
                    </h3>
                    
                    <div v-if="subscriberToDelete" class="bg-gray-50 dark:bg-gray-800 rounded-lg p-4 mb-4 text-left">
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <strong>Post:</strong> {{ subscriberToDelete.post_title }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                            <strong>WhatsApp:</strong> {{ formatWhatsApp(subscriberToDelete.whatsapp) }}
                        </p>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            <strong>E-mail:</strong> {{ subscriberToDelete.email }}
                        </p>
                    </div>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-6">
                        Esta ação não pode ser desfeita.
                    </p>
                    
                    <div class="flex justify-end space-x-3">
                        <button 
                            @click="closeDeleteModal"
                            class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 rounded-lg transition-colors duration-200"
                        >
                            Cancelar
                        </button>
                        <button 
                            @click="deleteSubscriber"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg transition-colors duration-200"
                        >
                            Excluir
                        </button>
                    </div>
                </div>
            </div>
        </Modal>

        <!-- Clear All Modal -->
        <Modal :show="showClearAllModal" @close="closeClearAllModal">
            <div class="p-6">
                <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 dark:bg-red-900 rounded-full mb-4">
                    <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                        Limpar Todas as Inscrições
                    </h3>
                    
                    <p class="text-gray-600 dark:text-gray-400 mb-4">
                        Você está prestes a remover <strong>{{ totalSubscribers }}</strong> inscrições.
                        Esta ação não pode ser desfeita.
                    </p>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            Digite "LIMPAR" para confirmar:
                        </label>
                        <input 
                            v-model="clearAllConfirmation"
                            type="text" 
                            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-800 text-gray-900 dark:text-white"
                            :class="{
                                'border-green-500 ring-2 ring-green-500 ring-opacity-50': clearAllConfirmation === 'LIMPAR'
                            }"
                            placeholder="Digite LIMPAR"
                        />
                    </div>
                    
                    <div class="flex justify-end space-x-3">
                        <button 
                            @click="closeClearAllModal"
                            class="px-4 py-2 text-gray-700 dark:text-gray-300 bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 rounded-lg transition-colors duration-200"
                        >
                            Cancelar
                        </button>
                        <button 
                            @click="clearAllSubscribers"
                            :disabled="clearAllConfirmation !== 'LIMPAR'"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 disabled:opacity-50 disabled:cursor-not-allowed text-white rounded-lg transition-colors duration-200"
                        >
                            Limpar Tudo
                        </button>
                    </div>
                </div>
            </div>
        </Modal>
    </AdminLayout>
</template>

<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref, watch } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
    subscribers: {
        type: Object,
        required: true
    },
    search: {
        type: String,
        default: ''
    },
    totalSubscribers: {
        type: Number,
        default: 0
    }
})

const searchQuery = ref(props.search || '')
const showSuccessToast = ref(false)
const successMessage = ref('')
const showDeleteModal = ref(false)
const subscriberToDelete = ref(null)
const showClearAllModal = ref(false)
const clearAllConfirmation = ref('')

// Busca automática
let searchTimeout = null
watch(searchQuery, (newValue) => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        router.get('/admin/blog-subscribers', {
            search: newValue.trim() || undefined
        }, {
            preserveState: true,
            preserveScroll: true,
            only: ['subscribers']
        })
    }, 500)
})

// Formatação de dados
const formatWhatsApp = (number) => {
    if (!number) return ''
    return `(${number.slice(0, 2)}) ${number.slice(2, 7)}-${number.slice(7)}`
}

const formatDate = (dateString) => {
    if (!dateString) return ''
    const date = new Date(dateString)
    return date.toLocaleDateString('pt-BR', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

// Modal de exclusão individual
const showDeleteModalFor = (subscriber) => {
    subscriberToDelete.value = subscriber
    showDeleteModal.value = true
}

const closeDeleteModal = () => {
    showDeleteModal.value = false
    subscriberToDelete.value = null
}

const deleteSubscriber = () => {
    if (!subscriberToDelete.value) return
    
    const subscriberEmail = subscriberToDelete.value.email // Salvar antes da requisição
    
    router.delete(`/admin/blog-subscribers/${subscriberToDelete.value.id}`, {
        onSuccess: (page) => {
            closeDeleteModal()
            showToast(`Inscrição de ${subscriberEmail} removida com sucesso`)
        }
    })
}

// Modal de limpeza total
const closeClearAllModal = () => {
    showClearAllModal.value = false
    clearAllConfirmation.value = ''
}

const clearAllSubscribers = () => {
    if (clearAllConfirmation.value !== 'LIMPAR') return
    
    router.delete('/admin/blog-subscribers-clear-all', {
        onSuccess: (page) => {
            closeClearAllModal()
            showToast(`Todas as ${props.totalSubscribers} inscrições foram removidas`)
        }
    })
}

// Toast de sucesso
const showToast = (message) => {
    successMessage.value = message
    showSuccessToast.value = true
    setTimeout(() => {
        showSuccessToast.value = false
    }, 4000)
}
</script>