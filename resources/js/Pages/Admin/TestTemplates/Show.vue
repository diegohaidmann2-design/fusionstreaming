<template>
  <AdminLayout>
    <Head title="Visualizar Template" />
    
    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex items-center justify-between mb-6">
              <div class="flex items-center">
                <Link :href="route('admin.test-templates.index')" 
                      class="text-gray-500 hover:text-gray-700 mr-4">
                  <i class="fas fa-arrow-left"></i> Voltar
                </Link>
                <h2 class="text-2xl font-bold text-gray-800">{{ template.name }}</h2>
              </div>
              
              <div class="flex space-x-2">
                <span :class="template.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                      class="inline-flex px-3 py-1 text-sm font-medium rounded-full">
                  {{ template.is_active ? 'Ativo' : 'Inativo' }}
                </span>
                <span v-if="template.is_default" class="bg-yellow-100 text-yellow-800 inline-flex px-3 py-1 text-sm font-medium rounded-full">
                  <i class="fas fa-star mr-1"></i>Padrão
                </span>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
              <!-- Template Info -->
              <div class="lg:col-span-1 space-y-6">
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                  <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-info-circle mr-2 text-blue-500"></i>Informações
                  </h3>
                  
                  <div class="space-y-4">
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Tipo</label>
                      <span :class="getTypeClass(template.type)" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full mt-1">
                        {{ getTypeText(template.type) }}
                      </span>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Assunto/Título</label>
                      <div class="text-gray-900 mt-1 font-medium">{{ template.subject }}</div>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Criado em</label>
                      <div class="text-gray-600 text-sm mt-1">{{ formatDate(template.created_at) }}</div>
                    </div>
                    
                    <div>
                      <label class="block text-sm font-medium text-gray-700">Atualizado em</label>
                      <div class="text-gray-600 text-sm mt-1">{{ formatDate(template.updated_at) }}</div>
                    </div>
                  </div>
                </div>

                <!-- Description -->
                <div v-if="template.description" class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                  <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    <i class="fas fa-file-alt mr-2 text-blue-500"></i>Descrição
                  </h3>
                  <p class="text-gray-700">{{ template.description }}</p>
                </div>

                <!-- Variables -->
                <div class="bg-purple-50 border border-purple-200 rounded-lg p-6">
                  <h3 class="text-lg font-semibold text-gray-800 mb-3">
                    <i class="fas fa-code mr-2 text-purple-500"></i>Variáveis Disponíveis
                  </h3>
                  <div class="grid grid-cols-1 gap-2">
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{name}}</code>
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{url}}</code>
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{username}}</code>
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{password}}</code>
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{expires_at}}</code>
                    <code class="bg-purple-100 px-3 py-2 rounded text-sm">{{link_name}}</code>
                  </div>
                </div>
              </div>

              <!-- Template Content -->
              <div class="lg:col-span-2 space-y-6">
                <!-- Raw Content -->
                <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                  <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-code mr-2 text-gray-600"></i>Conteúdo Original
                  </h3>
                  <div class="bg-gray-900 text-green-400 p-4 rounded font-mono text-sm whitespace-pre-wrap overflow-x-auto">{{ template.content }}</div>
                </div>

                <!-- Preview -->
                <div class="bg-white border border-gray-300 rounded-lg p-6 shadow-sm">
                  <h3 class="text-lg font-semibold text-gray-800 mb-4">
                    <i class="fas fa-eye mr-2 text-blue-600"></i>Preview com Dados de Exemplo
                  </h3>
                  
                  <div class="border border-gray-200 rounded-lg p-4 bg-gradient-to-r from-blue-50 to-purple-50">
                    <!-- Message Header -->
                    <div class="flex items-center mb-4 pb-3 border-b border-gray-200">
                      <div :class="getTypeClass(template.type)" class="px-3 py-1 rounded-full text-sm font-medium mr-3">
                        <i :class="getTypeIcon(template.type)" class="mr-1"></i>
                        {{ getTypeText(template.type) }}
                      </div>
                      <div class="text-gray-600 text-sm">{{ formatDate(new Date()) }}</div>
                    </div>
                    
                    <!-- Subject -->
                    <div class="mb-3">
                      <div class="text-lg font-semibold text-gray-800">{{ template.subject }}</div>
                    </div>
                    
                    <!-- Content Preview -->
                    <div class="bg-white border border-gray-200 rounded p-4 whitespace-pre-wrap text-gray-700 leading-relaxed">{{ previewContent }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t">
              <Link :href="route('admin.test-templates.index')" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                <i class="fas fa-arrow-left mr-2"></i>Voltar à Lista
              </Link>
              
              <div class="flex space-x-4">
                <button @click="duplicateTemplate" 
                        class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-copy mr-2"></i>Duplicar
                </button>
                
                <Link :href="route('admin.test-templates.edit', template.id)" 
                      class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-edit mr-2"></i>Editar
                </Link>
                
                <button @click="confirmDelete" 
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-trash mr-2"></i>Excluir
                </button>
              </div>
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
          Tem certeza que deseja excluir o template "{{ template.name }}"? 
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
  template: Object
})

const deleteModalShow = ref(false)
const processing = ref(false)

const previewContent = computed(() => {
  let content = props.template.content
  const sampleVariables = {
    name: 'João Silva',
    url: 'http://exemplo.com:8080',
    username: 'usuario123',
    password: 'senha456',
    expires_at: '25/08/2025 às 12:00',
    link_name: 'Servidor Premium HD'
  }
  
  Object.keys(sampleVariables).forEach(key => {
    const regex = new RegExp(`\\{\\{${key}\\}\\}`, 'g')
    content = content.replace(regex, sampleVariables[key])
  })
  
  return content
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

const getTypeIcon = (type) => {
  switch (type) {
    case 'email': return 'fas fa-envelope'
    case 'sms': return 'fas fa-sms'
    case 'whatsapp': return 'fab fa-whatsapp'
    default: return 'fas fa-message'
  }
}

const duplicateTemplate = () => {
  router.post(route('admin.test-templates.duplicate', props.template.id), {}, {
    preserveScroll: true
  })
}

const confirmDelete = () => {
  deleteModalShow.value = true
}

const deleteTemplate = () => {
  processing.value = true
  
  router.delete(route('admin.test-templates.destroy', props.template.id), {
    onSuccess: () => {
      router.visit(route('admin.test-templates.index'))
    },
    onError: () => {
      processing.value = false
    }
  })
}
</script>