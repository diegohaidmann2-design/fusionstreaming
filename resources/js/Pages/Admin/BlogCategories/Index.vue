<template>
    <Head title="Categorias do Blog - Admin" />

    <AdminLayout>
        <div class="p-6 bg-white dark:bg-gray-800 shadow rounded-lg">
            <!-- Header -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        Categorias do Blog
                    </h1>
                    <p class="text-gray-600 dark:text-gray-400 mt-1">
                        Gerencie as categorias dos posts do seu blog
                    </p>
                </div>
                <div class="mt-4 md:mt-0 flex space-x-3">
                    <Link 
                        :href="route('admin.blog.categories.create')"
                        class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white text-sm font-medium rounded-lg hover:from-red-700 hover:to-red-800 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-800 transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5"
                    >
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                        Nova Categoria
                    </Link>
                </div>
            </div>

            <!-- Bulk Actions -->
            <div v-if="selectedCategories.length > 0" class="mb-6 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-blue-800 dark:text-blue-200">
                        {{ selectedCategories.length }} categoria(s) selecionada(s)
                    </span>
                    <div class="flex space-x-2">
                        <button 
                            @click="bulkAction('activate')"
                            class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition-colors"
                        >
                            Ativar
                        </button>
                        <button 
                            @click="bulkAction('deactivate')"
                            class="px-3 py-1 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700 transition-colors"
                        >
                            Desativar
                        </button>
                        <button 
                            @click="bulkAction('delete')"
                            class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700 transition-colors"
                        >
                            Excluir
                        </button>
                    </div>
                </div>
            </div>

            <!-- Categories Table -->
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th scope="col" class="px-6 py-3">
                                <input 
                                    type="checkbox" 
                                    @change="toggleAllCategories"
                                    :checked="categories && selectedCategories.length === categories.length && categories.length > 0"
                                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                />
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Nome
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Descrição
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Posts
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Status
                            </th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                                Ações
                            </th>
                        </tr>
                    </thead>
                    <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                        <tr v-if="!categories || categories.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="flex flex-col items-center">
                                    <svg class="w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                                        Nenhuma categoria encontrada
                                    </h3>
                                    <p class="text-gray-500 dark:text-gray-400 mb-6">
                                        Crie sua primeira categoria para organizar os posts do blog
                                    </p>
                                    <Link 
                                        :href="route('admin.blog.categories.create')"
                                        class="inline-flex items-center px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                                    >
                                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        Nova Categoria
                                    </Link>
                                </div>
                            </td>
                        </tr>
                        <tr v-for="category in (categories || [])" :key="category.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-6 py-4">
                                <input 
                                    type="checkbox" 
                                    :value="category.id"
                                    v-model="selectedCategories"
                                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                                />
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div>
                                        <div class="text-sm font-medium text-gray-900 dark:text-white">
                                            {{ category.name }}
                                        </div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ category.slug }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="text-sm text-gray-900 dark:text-white">
                                    {{ category.description || '-' }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <Link 
                                    v-if="category.posts_count > 0"
                                    :href="route('admin.blog.index', { category: category.slug })"
                                    class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400 hover:bg-blue-200 dark:hover:bg-blue-900/30 transition-colors"
                                >
                                    {{ category.posts_count }} post(s)
                                </Link>
                                <span v-else class="text-sm text-gray-500 dark:text-gray-400">
                                    0 posts
                                </span>
                            </td>
                            <td class="px-6 py-4">
                                <span 
                                    :class="[
                                        'inline-flex items-center px-2 py-1 rounded-full text-xs font-medium',
                                        category.is_active 
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' 
                                            : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'
                                    ]"
                                >
                                    <span 
                                        :class="[
                                            'w-1.5 h-1.5 mr-1.5 rounded-full',
                                            category.is_active ? 'bg-green-400' : 'bg-red-400'
                                        ]"
                                    ></span>
                                    {{ category.is_active ? 'Ativo' : 'Inativo' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm font-medium">
                                <div class="flex items-center space-x-2">
                                    <Link 
                                        :href="route('admin.blog.categories.edit', category.id)"
                                        class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                        title="Editar"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </Link>
                                    <button 
                                        @click="deleteCategory(category)"
                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                        title="Excluir"
                                        :disabled="category.posts_count > 0"
                                        :class="{ 'opacity-50 cursor-not-allowed': category.posts_count > 0 }"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Delete Confirmation Modal -->
        <Modal :show="showDeleteModal" @close="showDeleteModal = false">
            <div class="p-6">
                <div class="flex items-center mb-4">
                    <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20">
                        <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
                <div class="text-center">
                    <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">
                        Confirmar Exclusão
                    </h3>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mb-6">
                        Tem certeza que deseja excluir a categoria "{{ categoryToDelete?.name }}"? 
                        Esta ação não pode ser desfeita.
                    </p>
                    <div class="flex justify-center space-x-3">
                        <button 
                            @click="showDeleteModal = false"
                            class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-600 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-800 transition-colors"
                        >
                            Cancelar
                        </button>
                        <button 
                            @click="confirmDelete"
                            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-lg hover:bg-red-700 focus:ring-4 focus:ring-red-300 dark:focus:ring-red-800 transition-colors"
                        >
                            Excluir
                        </button>
                    </div>
                </div>
            </div>
        </Modal>
    </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
        required: false
    }
})

const selectedCategories = ref([])
const showDeleteModal = ref(false)
const categoryToDelete = ref(null)

const toggleAllCategories = () => {
    if (!props.categories || props.categories.length === 0) return
    
    if (selectedCategories.value.length === props.categories.length) {
        selectedCategories.value = []
    } else {
        selectedCategories.value = props.categories.map(category => category.id)
    }
}

const deleteCategory = (category) => {
    if (category.posts_count > 0) {
        alert('Não é possível excluir uma categoria que possui posts vinculados.')
        return
    }
    
    categoryToDelete.value = category
    showDeleteModal.value = true
}

const confirmDelete = () => {
    if (categoryToDelete.value) {
        useForm().delete(route('admin.blog.categories.destroy', categoryToDelete.value.id), {
            onSuccess: () => {
                showDeleteModal.value = false
                categoryToDelete.value = null
            }
        })
    }
}

const bulkAction = (action) => {
    if (selectedCategories.value.length === 0) {
        alert('Selecione pelo menos uma categoria.')
        return
    }

    let message = ''
    switch (action) {
        case 'delete':
            message = `Tem certeza que deseja excluir ${selectedCategories.value.length} categoria(s)?`
            break
        case 'activate':
            message = `Tem certeza que deseja ativar ${selectedCategories.value.length} categoria(s)?`
            break
        case 'deactivate':
            message = `Tem certeza que deseja desativar ${selectedCategories.value.length} categoria(s)?`
            break
    }

    if (confirm(message)) {
        useForm({
            action: action,
            categories: selectedCategories.value
        }).post(route('admin.blog.categories.bulkAction'), {
            onSuccess: () => {
                selectedCategories.value = []
            }
        })
    }
}
</script>