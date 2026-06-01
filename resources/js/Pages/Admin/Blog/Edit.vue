<template>
    <AdminLayout>
        <div class="py-6">
            <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
                <form @submit.prevent="submit" class="space-y-6">
                    <!-- Header -->
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                                        Editar Post
                                    </h2>
                                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                        Edite as informações do post "{{ post.title }}"
                                    </p>
                                </div>
                                <div class="flex space-x-3">
                                    <Link :href="route('admin.blog.index')" class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-lg font-semibold text-xs text-gray-700 dark:text-gray-300 uppercase tracking-widest shadow-sm hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-red-500 transition ease-in-out duration-150">
                                        Cancelar
                                    </Link>
                                    <button type="submit" :disabled="form.processing" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 border border-transparent rounded-lg font-semibold text-xs text-white uppercase tracking-widest hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 disabled:opacity-50 transition ease-in-out duration-150">
                                        <svg v-if="form.processing" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        {{ form.processing ? 'Salvando...' : 'Atualizar Post' }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Error Message -->
                            <div v-if="$page.props.errors.error" class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <div class="ml-3">
                                        <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                                            Erro ao atualizar o post
                                        </h3>
                                        <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                                            {{ $page.props.errors.error }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Title -->
                            <div>
                                <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Título do Post *
                                </label>
                                <input
                                    id="title"
                                    v-model="form.title"
                                    type="text"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="Digite o título do post"
                                    required
                                />
                                <InputError :message="form.errors.title" class="mt-2" />
                            </div>

                            <!-- Slug -->
                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    URL Slug
                                </label>
                                <input
                                    id="slug"
                                    v-model="form.slug"
                                    type="text"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="url-do-post"
                                />
                                <InputError :message="form.errors.slug" class="mt-2" />
                            </div>

                            <!-- Excerpt -->
                            <div>
                                <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Resumo *
                                </label>
                                <textarea
                                    id="excerpt"
                                    v-model="form.excerpt"
                                    rows="3"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="Escreva um breve resumo do post"
                                    required
                                ></textarea>
                                <InputError :message="form.errors.excerpt" class="mt-2" />
                            </div>

                            <!-- Category, Status and Views Row -->
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Categoria *
                                    </label>
                                    <select
                                        id="category_id"
                                        v-model="form.category_id"
                                        class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                        required
                                    >
                                        <option value="">Selecione uma categoria</option>
                                        <option v-for="category in categories" :key="category.id" :value="category.id">
                                            {{ category.name }}
                                        </option>
                                    </select>
                                    <InputError :message="form.errors.category_id" class="mt-2" />
                                </div>

                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Status *
                                    </label>
                                    <select
                                        id="status"
                                        v-model="form.status"
                                        class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    >
                                        <option value="draft">Rascunho</option>
                                        <option value="published">Publicado</option>
                                        <option value="archived">Arquivado</option>
                                    </select>
                                    <InputError :message="form.errors.status" class="mt-2" />
                                </div>

                                <div>
                                    <label for="fake_views_count" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Views Fictícias
                                    </label>
                                    <input
                                        id="fake_views_count"
                                        v-model="form.fake_views_count"
                                        type="number"
                                        min="0"
                                        class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                        placeholder="0"
                                    />
                                    <InputError :message="form.errors.fake_views_count" class="mt-2" />
                                </div>

                                <div class="flex items-center">
                                    <div class="flex items-center h-5 mt-6">
                                        <input
                                            id="is_featured"
                                            v-model="form.is_featured"
                                            type="checkbox"
                                            class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 dark:border-gray-600 rounded"
                                        />
                                        <label for="is_featured" class="ml-2 text-sm font-medium text-gray-700 dark:text-gray-300">
                                            Post em destaque
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Featured Image -->
                            <div>
                                <label for="featured_image" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Imagem de Destaque
                                </label>
                                <div v-if="post.featured_image" class="mb-4">
                                    <img :src="`/storage/${post.featured_image}`" alt="Imagem atual" class="h-32 w-auto rounded-lg shadow-md" />
                                    <p class="text-sm text-gray-500 mt-2">Imagem atual</p>
                                </div>
                                <input
                                    id="featured_image"
                                    type="file"
                                    accept="image/*"
                                    class="block w-full text-sm text-gray-500 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-red-50 file:text-red-700 hover:file:bg-red-100"
                                    @change="handleImageUpload"
                                />
                                <InputError :message="form.errors.featured_image" class="mt-2" />
                            </div>

                            <!-- Content Editor -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Conteúdo do Post *
                                </label>
                                <div class="border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700">
                                    <QuillEditor
                                        v-model:content="form.content"
                                        content-type="html"
                                        :options="editorOptions"
                                        class="min-h-[400px] quill-dark-theme"
                                        aria-label="Editor de conteúdo do post"
                                    />
                                </div>
                                <InputError :message="form.errors.content" class="mt-2" />
                            </div>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="bg-white dark:bg-gray-800 shadow-lg rounded-xl overflow-hidden">
                        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                                Configurações SEO
                            </h3>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                Otimize seu post para mecanismos de busca
                            </p>
                        </div>

                        <div class="p-6 space-y-6">
                            <!-- Meta Title -->
                            <div>
                                <label for="meta_title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Meta Título (60 caracteres)
                                </label>
                                <input
                                    id="meta_title"
                                    v-model="form.meta_title"
                                    type="text"
                                    maxlength="60"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="Título otimizado para SEO"
                                />
                                <div class="mt-1 text-xs text-gray-500">
                                    {{ (form.meta_title || '').length }}/60 caracteres
                                </div>
                            </div>

                            <!-- Meta Description -->
                            <div>
                                <label for="meta_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Meta Descrição (160 caracteres)
                                </label>
                                <textarea
                                    id="meta_description"
                                    v-model="form.meta_description"
                                    rows="3"
                                    maxlength="160"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="Descrição que aparecerá nos resultados de busca"
                                ></textarea>
                                <div class="mt-1 text-xs text-gray-500">
                                    {{ (form.meta_description || '').length }}/160 caracteres
                                </div>
                            </div>

                            <!-- Meta Keywords -->
                            <div>
                                <label for="meta_keywords" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Palavras-chave (separadas por vírgula)
                                </label>
                                <input
                                    id="meta_keywords"
                                    v-model="form.meta_keywords"
                                    type="text"
                                    class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-md shadow-sm focus:ring-red-500 focus:border-red-500 sm:text-sm"
                                    placeholder="ponto sky, tv por assinatura, streaming"
                                />
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3'
import { QuillEditor } from '@vueup/vue-quill'
import '@vueup/vue-quill/dist/vue-quill.snow.css'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputError from '@/Components/InputError.vue'

const props = defineProps({
    post: Object,
    categories: Array
})

const form = useForm({
    title: props.post.title,
    slug: props.post.slug,
    excerpt: props.post.excerpt,
    content: props.post.content,
    category_id: props.post.category_id,
    featured_image: null,
    status: props.post.status,
    is_featured: props.post.is_featured,
    fake_views_count: props.post.fake_views_count || 0,
    meta_title: props.post.meta_data?.meta_title || '',
    meta_description: props.post.meta_data?.meta_description || '',
    meta_keywords: props.post.meta_data?.meta_keywords ? props.post.meta_data.meta_keywords.join(', ') : ''
})

const editorOptions = {
    theme: 'snow',
    modules: {
        toolbar: [
            [{ 'header': [1, 2, 3, false] }],
            ['bold', 'italic', 'underline', 'strike'],
            [{ 'color': [] }, { 'background': [] }],
            [{ 'list': 'ordered'}, { 'list': 'bullet' }],
            [{ 'align': [] }],
            ['link', 'image', 'video'],
            ['blockquote', 'code-block'],
            ['clean']
        ]
    },
    placeholder: 'Escreva o conteúdo do seu post aqui...'
}

const handleImageUpload = (event) => {
    const file = event.target.files[0]
    if (file) {
        form.featured_image = file
    }
}

const submit = () => {
    form.transform((data) => ({
        ...data,
        is_featured: data.is_featured ? 1 : 0
    })).put(route('admin.blog.update', props.post.id), {
        onSuccess: () => {
            // Redirect handled by controller
        }
    })
}
</script>

<style>
/* Quill Editor Dark Mode Customizations */
.dark .quill-dark-theme .ql-toolbar {
    @apply bg-gray-700 border-gray-600;
}

.dark .quill-dark-theme .ql-toolbar .ql-picker-label,
.dark .quill-dark-theme .ql-toolbar .ql-picker-item,
.dark .quill-dark-theme .ql-toolbar button {
    @apply text-gray-200;
}

.dark .quill-dark-theme .ql-toolbar button:hover {
    @apply bg-gray-600;
}

.dark .quill-dark-theme .ql-toolbar .ql-picker-options {
    @apply bg-gray-700 border-gray-600;
}

.dark .quill-dark-theme .ql-container {
    @apply bg-gray-700 border-gray-600;
}

.dark .quill-dark-theme .ql-editor {
    @apply bg-gray-700 text-gray-100;
}

.dark .quill-dark-theme .ql-editor.ql-blank::before {
    @apply text-gray-400;
}

.dark .quill-dark-theme .ql-editor p,
.dark .quill-dark-theme .ql-editor ol,
.dark .quill-dark-theme .ql-editor ul,
.dark .quill-dark-theme .ql-editor pre,
.dark .quill-dark-theme .ql-editor blockquote,
.dark .quill-dark-theme .ql-editor h1,
.dark .quill-dark-theme .ql-editor h2,
.dark .quill-dark-theme .ql-editor h3,
.dark .quill-dark-theme .ql-editor h4,
.dark .quill-dark-theme .ql-editor h5,
.dark .quill-dark-theme .ql-editor h6 {
    @apply text-gray-100;
}

/* Supressão de avisos de depreciação */
.quill-warning-suppression {
    display: none !important;
}
</style>