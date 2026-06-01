<template>
    <AdminLayout>
        <div class="py-6">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                    Gerenciamento do Blog
                                </h2>
                                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                    Gerencie posts, categorias e conteúdo do blog
                                </p>
                            </div>
                            <div class="flex space-x-3">
                                <Link href="/admin/blog/create" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Novo Post
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Stats Cards -->
                    <div class="p-6 border-b border-gray-200 dark:border-gray-700">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-6">
                            <StatsCard 
                                title="Total Posts"
                                :value="stats.total"
                                icon="📝"
                                gradient="from-blue-600 to-blue-700"
                            />
                            <StatsCard 
                                title="Publicados"
                                :value="stats.published"
                                icon="✅"
                                gradient="from-green-600 to-green-700"
                            />
                            <StatsCard 
                                title="Rascunhos"
                                :value="stats.drafts"
                                icon="📄"
                                gradient="from-yellow-600 to-yellow-700"
                            />
                            <StatsCard 
                                title="Views Fictícias"
                                :value="stats.fake_views"
                                icon="👁️"
                                gradient="from-purple-600 to-purple-700"
                            />
                            <StatsCard 
                                title="Views Reais"
                                :value="stats.real_views"
                                icon="📊"
                                gradient="from-green-600 to-green-700"
                            />
                        </div>
                    </div>

                    <!-- Filters -->
                    <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                        <div class="flex flex-col sm:flex-row sm:items-center gap-4">
                            <div class="relative flex-1">
                                <input 
                                    v-model="filters.search"
                                    type="text" 
                                    placeholder="Buscar posts..." 
                                    class="block w-full pl-10 pr-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md leading-5 bg-white dark:bg-gray-700 text-gray-900 dark:text-white placeholder-gray-500 focus:outline-none focus:placeholder-gray-400 focus:ring-1 focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    @input="debouncedSearch"
                                >
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </div>
                            <select 
                                v-model="filters.status"
                                @change="loadPosts"
                                class="block py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm"
                            >
                                <option value="all">Todos os Status</option>
                                <option value="published">Publicado</option>
                                <option value="draft">Rascunho</option>
                                <option value="archived">Arquivado</option>
                            </select>
                            <select 
                                v-model="filters.category"
                                @change="loadPosts"
                                class="block py-2 px-3 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white rounded-md shadow-sm focus:outline-none focus:ring-red-500 focus:border-red-500 sm:text-sm"
                            >
                                <option value="all">Todas Categorias</option>
                                <option v-for="category in categories" :key="category.id" :value="category.slug">
                                    {{ category.name }}
                                </option>
                            </select>
                        </div>
                    </div>

                    <!-- Posts List -->
                    <div class="divide-y divide-gray-200 dark:divide-gray-700" v-if="posts && posts.data && posts.data.length > 0">
                        <div v-for="post in posts.data" :key="post.id" class="px-6 py-4 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors duration-200">
                            <div class="flex items-start justify-between">
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center space-x-3 mb-2">
                                        <Link :href="`/admin/blog/${post.id}`" class="text-lg font-semibold text-gray-900 dark:text-white hover:text-red-600 dark:hover:text-red-400 truncate">
                                            {{ post.title }}
                                        </Link>
                                        <span 
                                            :class="{
                                                'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200': post.status === 'published',
                                                'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200': post.status === 'draft',
                                                'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200': post.status === 'archived'
                                            }" 
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                        >
                                            {{ statusLabels[post.status] }}
                                        </span>
                                        <span v-if="post.is_featured" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200">
                                            ⭐ Destaque
                                        </span>
                                    </div>
                                    <p class="text-sm text-gray-600 dark:text-gray-300 mb-2 line-clamp-2">
                                        {{ post.excerpt }}
                                    </p>
                                    <div class="flex items-center text-xs text-gray-500 dark:text-gray-400 space-x-4">
                                        <span>Por <span class="font-medium">{{ post.author?.name || 'Autor desconhecido' }}</span></span>
                                        <span>{{ post.category?.name || 'Sem categoria' }}</span>
                                        <span>{{ formatDate(post.created_at) }}</span>
                                        <span v-if="post.views_count">{{ post.views_count }} visualizações</span>
                                    </div>
                                </div>
                                <div class="ml-6 flex items-center space-x-2">
                                    <Link :href="`/admin/blog/${post.id}/edit`" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                        </svg>
                                    </Link>
                                    <button @click="deletePost(post)" class="text-gray-400 hover:text-red-600 transition-colors">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <div v-else class="px-6 py-12 text-center">
                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Nenhum post encontrado</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Comece criando seu primeiro post do blog.</p>
                        <div class="mt-6">
                            <Link :href="route('admin.blog.create')" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                                <svg class="-ml-1 mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                                </svg>
                                Criar Post
                            </Link>
                        </div>
                    </div>

                    <!-- Pagination -->
                    <div v-if="posts && posts.data && posts.data.length > 0" class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
                        <div class="flex items-center justify-between">
                            <div class="text-sm text-gray-700 dark:text-gray-300">
                                Mostrando {{ posts.from }} a {{ posts.to }} de {{ posts.total }} posts
                            </div>
                            <div class="flex items-center space-x-2">
                                <Link 
                                    v-if="posts.prev_page_url"
                                    :href="posts.prev_page_url" 
                                    class="px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors"
                                >
                                    Anterior
                                </Link>
                                <Link 
                                    v-if="posts.next_page_url"
                                    :href="posts.next_page_url" 
                                    class="px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors"
                                >
                                    Próximo
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/StatsCard.vue'

const props = defineProps({
    posts: {
        type: Object,
        default: () => ({ data: [] })
    },
    categories: {
        type: Array,
        default: () => []
    },
    filters: {
        type: Object,
        default: () => ({})
    },
    stats: {
        type: Object,
        default: () => ({
            total: 0,
            published: 0,
            drafts: 0,
            views: 0
        })
    }
})

const filters = reactive({
    search: props.filters?.search || '',
    status: props.filters?.status || 'all',
    category: props.filters?.category || 'all'
})

const statusLabels = {
    published: 'Publicado',
    draft: 'Rascunho',
    archived: 'Arquivado'
}

let searchTimeout = null

const debouncedSearch = () => {
    clearTimeout(searchTimeout)
    searchTimeout = setTimeout(() => {
        loadPosts()
    }, 500)
}

const loadPosts = () => {
    router.get(route('admin.blog.index'), filters, {
        preserveState: true,
        preserveScroll: true
    })
}

const deletePost = (post) => {
    if (confirm(`Tem certeza que deseja excluir o post "${post.title}"?`)) {
        router.delete(route('admin.blog.destroy', post.id))
    }
}

const formatDate = (dateString) => {
    const date = new Date(dateString)
    return date.toLocaleDateString('pt-BR', {
        day: '2-digit',
        month: '2-digit', 
        year: 'numeric'
    })
}

onMounted(() => {
    // Load initial data if needed
})
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>