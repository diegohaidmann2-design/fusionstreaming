<template>
  <AdminLayout page-title="Base de Conhecimento do Chatbot" page-description="Gerenciar perguntas e respostas do chatbot de forma segura">
    <div class="space-y-6">
      <!-- Header com estatísticas -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <StatsCard
          title="Total de Perguntas"
          :value="stats.total"
          icon="chat"
          :trend="0"
          color="blue"
        />
        <StatsCard
          title="Perguntas Ativas"
          :value="stats.active"
          icon="check-circle"
          :trend="0"
          color="green"
        />
        <StatsCard
          title="Perguntas Inativas"
          :value="stats.inactive"
          icon="x-circle"
          :trend="0"
          color="red"
        />
      </div>

      <!-- Cabeçalho com botão adicionar -->
      <div class="bg-white dark:bg-slate-800 shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700">
          <div class="flex justify-between items-center">
            <div>
              <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                Perguntas e Respostas do Chatbot
              </h2>
              <p class="text-sm text-gray-500 dark:text-slate-400 mt-1">
                Gerencie as perguntas e respostas que o chatbot utiliza. 
                <strong>Importante:</strong> Estas configurações NÃO afetam o histórico de conversas já ocorridas.
              </p>
            </div>
            <button 
              @click="showCreateModal = true" 
              class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200 flex items-center space-x-2"
            >
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
              </svg>
              <span>Adicionar Pergunta</span>
            </button>
          </div>
        </div>

        <!-- Filtros -->
        <div class="p-6 border-b border-gray-200 dark:border-slate-700 bg-gray-50 dark:bg-slate-700">
          <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            <!-- Busca -->
            <div class="md:col-span-2">
              <input
                v-model="search"
                type="text"
                placeholder="Buscar por pergunta, resposta, categoria..."
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                @input="debouncedSearch"
              />
            </div>

            <!-- Filtro por categoria -->
            <div>
              <select
                v-model="filters.category"
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                @change="applyFilters"
              >
                <option value="">Todas as Categorias</option>
                <option v-for="category in categories" :key="category" :value="category">
                  {{ category }}
                </option>
              </select>
            </div>

            <!-- Filtro por step -->
            <div>
              <select
                v-model="filters.step"
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                @change="applyFilters"
              >
                <option value="">Todos os Steps</option>
                <option v-for="step in steps" :key="step" :value="step">
                  {{ step }}
                </option>
              </select>
            </div>

            <!-- Filtro por status -->
            <div>
              <select
                v-model="filters.active"
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                @change="applyFilters"
              >
                <option value="">Todos</option>
                <option value="1">Ativas</option>
                <option value="0">Inativas</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Ações em massa -->
        <div v-if="selectedItems.length > 0" class="p-4 bg-green-50 dark:bg-green-900/20 border-b border-green-200 dark:border-green-800">
          <div class="flex items-center justify-between">
            <span class="text-sm text-green-800 dark:text-green-200">
              {{ selectedItems.length }} item(ns) selecionado(s)
            </span>
            <div class="flex space-x-2">
              <button
                @click="bulkAction('activate')"
                class="px-3 py-1 bg-green-600 text-white rounded text-sm hover:bg-green-700 transition-colors"
              >
                Ativar
              </button>
              <button
                @click="bulkAction('deactivate')"
                class="px-3 py-1 bg-yellow-600 text-white rounded text-sm hover:bg-yellow-700 transition-colors"
              >
                Desativar
              </button>
              <button
                @click="bulkAction('delete')"
                class="px-3 py-1 bg-red-600 text-white rounded text-sm hover:bg-red-700 transition-colors"
              >
                Excluir
              </button>
            </div>
          </div>
        </div>

        <!-- Tabela -->
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
            <thead class="bg-gray-50 dark:bg-slate-700">
              <tr>
                <th class="px-6 py-3 text-left">
                  <input
                    type="checkbox"
                    @change="toggleAll"
                    class="rounded border-gray-300 text-green-600 focus:ring-green-500"
                  />
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Pergunta/Resposta
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Categoria/Step
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Ordem
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Ações
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
              <tr
                v-for="item in knowledge.data"
                :key="item.id"
                class="hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors duration-200"
              >
                <td class="px-6 py-4">
                  <input
                    v-model="selectedItems"
                    :value="item.id"
                    type="checkbox"
                    class="rounded border-gray-300 text-green-600 focus:ring-green-500"
                  />
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ item.question_pattern }}
                  </div>
                  <div class="text-sm text-gray-500 dark:text-slate-400 truncate max-w-md">
                    {{ item.answer_text }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm">
                    <span v-if="item.category" class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400">
                      {{ item.category }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                    Step: {{ item.step_identifier }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <button
                    @click="toggleActive(item)"
                    :class="item.is_active 
                      ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400' 
                      : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400'"
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full cursor-pointer hover:opacity-80 transition-opacity"
                  >
                    {{ item.is_active ? 'Ativa' : 'Inativa' }}
                  </button>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-slate-400">
                  {{ item.display_order }}
                </td>
                <td class="px-6 py-4 text-right text-sm font-medium">
                  <div class="flex justify-end space-x-2">
                    <button
                      @click="editItem(item)"
                      class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                    >
                      <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                      </svg>
                      Editar
                    </button>
                    <button
                      @click="deleteItem(item)"
                      class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200"
                    >
                      <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      Excluir
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Paginação -->
        <div v-if="knowledge.data.length > 0" class="bg-white dark:bg-slate-800 px-6 py-3 border-t border-gray-200 dark:border-slate-700">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-slate-300">
              Mostrando {{ knowledge.from }} até {{ knowledge.to }} de {{ knowledge.total }} resultados
            </div>
            <div class="flex space-x-2">
              <template v-for="link in knowledge.links" :key="`link-${link.label}`">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'px-3 py-1 text-sm rounded',
                    link.active
                      ? 'bg-green-600 text-white'
                      : 'text-gray-700 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700'
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  :class="[
                    'px-3 py-1 text-sm rounded',
                    link.active
                      ? 'bg-green-600 text-white'
                      : 'text-gray-400 dark:text-slate-500 cursor-not-allowed'
                  ]"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>

        <!-- Estado vazio -->
        <div v-if="knowledge.data.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Nenhuma pergunta encontrada</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
            Nenhuma pergunta corresponde aos filtros aplicados.
          </p>
        </div>
      </div>
    </div>

    <!-- Modal de Criação/Edição será implementado separadamente -->
    <KnowledgeBaseModal 
      v-if="showCreateModal || showEditModal"
      :item="editingItem"
      :categories="categories"
      :steps="steps"
      @close="closeModals"
      @saved="refreshData"
    />
    
    <!-- Modal de confirmação para exclusão -->
    <div v-if="itemToDelete" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="itemToDelete = null"></div>
        <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20 sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
              </div>
              <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                  Excluir Pergunta da Base de Conhecimento
                </h3>
                <div class="mt-2">
                  <p class="text-sm text-gray-500 dark:text-slate-400">
                    Tem certeza que deseja excluir esta pergunta? Esta ação não pode ser desfeita.
                  </p>
                  <div class="mt-3 bg-gray-50 dark:bg-slate-700 rounded-lg p-3">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                      {{ itemToDelete.question_pattern }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 dark:bg-slate-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
              @click="confirmDelete"
              type="button"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Excluir
            </button>
            <button
              @click="itemToDelete = null"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref, reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/StatsCard.vue'
import KnowledgeBaseModal from './KnowledgeBaseModal.vue'

const props = defineProps({
  knowledge: Object,
  categories: Array,
  steps: Array,
  filters: Object,
  stats: Object
})

// Reactive data
const selectedItems = ref([])
const search = ref(props.filters.search || '')
const showCreateModal = ref(false)
const showEditModal = ref(false)
const editingItem = ref(null)
const itemToDelete = ref(null)

const filters = reactive({
  category: props.filters.category || '',
  step: props.filters.step || '',
  active: props.filters.active || '',
  search: props.filters.search || ''
})

// Methods
const debouncedSearch = (() => {
  let timeout
  return () => {
    clearTimeout(timeout)
    timeout = setTimeout(() => {
      filters.search = search.value
      applyFilters()
    }, 500)
  }
})()

const applyFilters = () => {
  router.get(route('admin.knowledge-base.index'), 
    Object.fromEntries(Object.entries(filters).filter(([_, v]) => v !== '')), 
    { preserveState: true }
  )
}

const toggleAll = (event) => {
  if (event.target.checked) {
    selectedItems.value = props.knowledge.data.map(item => item.id)
  } else {
    selectedItems.value = []
  }
}

const toggleActive = async (item) => {
  try {
    const response = await axios.patch(`/admin/knowledge-base/${item.id}/toggle`)
    if (response.data.success) {
      router.reload()
    }
  } catch (error) {
    console.error('Erro ao alterar status:', error)
    alert('Erro ao alterar status. Tente novamente.')
  }
}

const editItem = (item) => {
  editingItem.value = item
  showEditModal.value = true
}

const deleteItem = (item) => {
  itemToDelete.value = item
}

const confirmDelete = async () => {
  try {
    await axios.delete(`/admin/knowledge-base/${itemToDelete.value.id}`)
    router.reload()
    itemToDelete.value = null
  } catch (error) {
    console.error('Erro ao excluir:', error)
    alert('Erro ao excluir. Tente novamente.')
  }
}

const bulkAction = async (action) => {
  if (selectedItems.value.length === 0) return
  
  try {
    await axios.post('/admin/knowledge-base/bulk-action', {
      action: action,
      ids: selectedItems.value
    })
    router.reload()
    selectedItems.value = []
  } catch (error) {
    console.error('Erro na ação em massa:', error)
    alert('Erro na operação. Tente novamente.')
  }
}

const closeModals = () => {
  showCreateModal.value = false
  showEditModal.value = false
  editingItem.value = null
}

const refreshData = () => {
  router.reload()
  closeModals()
}
</script>