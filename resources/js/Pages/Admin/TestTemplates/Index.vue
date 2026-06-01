<template>
  <AdminLayout>
    <Head title="Templates de Mensagens" />
    
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex justify-between items-center mb-6">
              <h2 class="text-2xl font-bold text-gray-800">Templates de Mensagens</h2>
              <Link :href="route('admin.test-templates.create')" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-plus mr-2"></i>Novo Template
              </Link>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
              <div class="bg-blue-100 border border-blue-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-envelope text-2xl text-blue-600 mr-4"></i>
                  <div>
                    <div class="text-blue-800 font-bold">Total Templates</div>
                    <div class="text-2xl font-bold text-blue-600">{{ templates.data.length }}</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-green-100 border border-green-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-check-circle text-2xl text-green-600 mr-4"></i>
                  <div>
                    <div class="text-green-800 font-bold">Ativos</div>
                    <div class="text-2xl font-bold text-green-600">{{ activeTemplates }}</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-yellow-100 border border-yellow-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-star text-2xl text-yellow-600 mr-4"></i>
                  <div>
                    <div class="text-yellow-800 font-bold">Padrão</div>
                    <div class="text-2xl font-bold text-yellow-600">{{ defaultTemplates }}</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-purple-100 border border-purple-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-layer-group text-2xl text-purple-600 mr-4"></i>
                  <div>
                    <div class="text-purple-800 font-bold">Tipos</div>
                    <div class="text-2xl font-bold text-purple-600">{{ uniqueTypes }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Templates Table -->
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Assunto</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Padrão</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Criado</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="template in templates.data" :key="template.id">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                      {{ template.name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="getTypeClass(template.type)" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ getTypeText(template.type) }}
                      </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-900 max-w-xs truncate">
                      {{ template.subject }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="template.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ template.is_active ? 'Ativo' : 'Inativo' }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span v-if="template.is_default" class="bg-yellow-100 text-yellow-800 inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        <i class="fas fa-star mr-1"></i>Padrão
                      </span>
                      <span v-else class="text-gray-400 text-xs">-</span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ formatDate(template.created_at) }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                      <div class="flex space-x-2">
                        <Link :href="route('admin.test-templates.show', template.id)" 
                              class="text-blue-600 hover:text-blue-900">
                          <i class="fas fa-eye"></i>
                        </Link>
                        <Link :href="route('admin.test-templates.edit', template.id)" 
                              class="text-green-600 hover:text-green-900">
                          <i class="fas fa-edit"></i>
                        </Link>
                        <button @click="duplicateTemplate(template.id)" 
                                class="text-yellow-600 hover:text-yellow-900">
                          <i class="fas fa-copy"></i>
                        </button>
                        <button @click="confirmDelete(template)" 
                                class="text-red-600 hover:text-red-900">
                          <i class="fas fa-trash"></i>
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div v-if="templates.links" class="mt-6">
              <nav class="flex items-center justify-between">
                <div class="flex-1 flex justify-between sm:hidden">
                  <Link v-if="templates.prev_page_url" 
                        :href="templates.prev_page_url" 
                        class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Anterior
                  </Link>
                  <Link v-if="templates.next_page_url" 
                        :href="templates.next_page_url"
                        class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                    Próximo
                  </Link>
                </div>
                <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                  <div>
                    <p class="text-sm text-gray-700">
                      Mostrando {{ templates.from || 0 }} a {{ templates.to || 0 }} de {{ templates.total || 0 }} resultados
                    </p>
                  </div>
                  <div>
                    <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                      <Link v-for="link in templates.links" 
                            :key="link.label"
                            :href="link.url || '#'"
                            v-html="link.label"
                            :class="link.active 
                              ? 'bg-blue-50 border-blue-500 text-blue-600 z-10' 
                              : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                            class="relative inline-flex items-center px-4 py-2 border text-sm font-medium">
                      </Link>
                    </nav>
                  </div>
                </div>
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Modal -->
    <Modal :show="deleteModalShow" @close="deleteModalShow = false">
      <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
          Confirmar Exclusão
        </h3>
        <p class="text-gray-600 mb-6">
          Tem certeza que deseja excluir o template "{{ templateToDelete?.name }}"? 
          Esta ação não pode ser desfeita.
        </p>
        <div class="flex justify-end space-x-4">
          <SecondaryButton @click="deleteModalShow = false">
            Cancelar
          </SecondaryButton>
          <DangerButton @click="deleteTemplate" :disabled="processing">
            {{ processing ? 'Excluindo...' : 'Excluir' }}
          </DangerButton>
        </div>
      </div>
    </Modal>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Modal from '@/Components/Modal.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'

const props = defineProps({
  templates: Object
})

const deleteModalShow = ref(false)
const templateToDelete = ref(null)
const processing = ref(false)

const activeTemplates = computed(() => {
  return props.templates.data.filter(template => template.is_active).length
})

const defaultTemplates = computed(() => {
  return props.templates.data.filter(template => template.is_default).length
})

const uniqueTypes = computed(() => {
  const types = [...new Set(props.templates.data.map(template => template.type))]
  return types.length
})

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const getTypeClass = (type) => {
  switch (type) {
    case 'email': return 'bg-blue-100 text-blue-800'
    case 'sms': return 'bg-green-100 text-green-800'
    case 'whatsapp': return 'bg-green-100 text-green-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}

const getTypeText = (type) => {
  switch (type) {
    case 'email': return 'E-mail'
    case 'sms': return 'SMS'
    case 'whatsapp': return 'WhatsApp'
    default: return type
  }
}

const confirmDelete = (template) => {
  templateToDelete.value = template
  deleteModalShow.value = true
}

const deleteTemplate = () => {
  if (!templateToDelete.value) return
  
  processing.value = true
  
  router.delete(route('admin.test-templates.destroy', templateToDelete.value.id), {
    onSuccess: () => {
      deleteModalShow.value = false
      templateToDelete.value = null
    },
    onError: () => {
      processing.value = false
    },
    onFinish: () => {
      processing.value = false
    }
  })
}

const duplicateTemplate = (templateId) => {
  router.post(route('admin.test-templates.duplicate', templateId), {}, {
    preserveScroll: true
  })
}
</script>