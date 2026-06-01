<template>
  <AdminLayout>
    <Head title="Detalhes do Link de Teste" />
    
    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex items-center mb-6">
              <Link :href="route('admin.test-links.index')" 
                    class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i> Voltar
              </Link>
              <h2 class="text-2xl font-bold text-gray-800">{{ testLink.name }}</h2>
            </div>

            <!-- Status Badge -->
            <div class="mb-6">
              <span :class="testLink.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                    class="inline-flex px-3 py-1 text-sm font-medium rounded-full mr-3">
                {{ testLink.is_active ? 'Ativo' : 'Inativo' }}
              </span>
              <span :class="testLink.is_adult ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                    class="inline-flex px-3 py-1 text-sm font-medium rounded-full">
                {{ testLink.is_adult ? 'Com Conteúdo Adulto' : 'Sem Conteúdo Adulto' }}
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <!-- Informações do Link -->
              <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                  Informações do Link
                </h3>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Nome</label>
                  <div class="text-lg text-gray-900">{{ testLink.name }}</div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">URL</label>
                  <div class="text-sm text-gray-900 break-all bg-gray-50 p-3 rounded border font-mono">
                    {{ testLink.url }}
                    <button @click="copyToClipboard(testLink.url)" 
                            class="ml-2 text-blue-600 hover:text-blue-800">
                      <i class="fas fa-copy"></i>
                    </button>
                  </div>
                </div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Usuário</label>
                    <div class="text-lg text-gray-900 font-mono">
                      {{ testLink.username || 'Gerado automaticamente' }}
                      <button v-if="testLink.username" 
                              @click="copyToClipboard(testLink.username)" 
                              class="ml-2 text-blue-600 hover:text-blue-800">
                        <i class="fas fa-copy"></i>
                      </button>
                    </div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Senha</label>
                    <div class="text-lg text-gray-900 font-mono">
                      {{ testLink.password || 'Gerada automaticamente' }}
                      <button v-if="testLink.password" 
                              @click="copyToClipboard(testLink.password)" 
                              class="ml-2 text-blue-600 hover:text-blue-800">
                        <i class="fas fa-copy"></i>
                      </button>
                    </div>
                  </div>
                </div>

                <div>
                  <label class="block text-sm font-medium text-gray-700">Prioridade</label>
                  <div class="text-lg text-gray-900">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                      {{ testLink.priority }} - {{ getPriorityText(testLink.priority) }}
                    </span>
                  </div>
                </div>
              </div>

              <!-- Estatísticas -->
              <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                  Estatísticas
                </h3>
                
                <div class="grid grid-cols-1 gap-4">
                  <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
                    <div class="text-blue-800 font-bold">Total de Usos</div>
                    <div class="text-2xl font-bold text-blue-600">{{ testLink.usage_count || 0 }}</div>
                  </div>
                  
                  <div class="bg-green-50 border border-green-200 p-4 rounded-lg">
                    <div class="text-green-800 font-bold">Último Uso</div>
                    <div class="text-sm text-green-600">
                      {{ testLink.last_used_at ? formatDate(testLink.last_used_at) : 'Nunca usado' }}
                    </div>
                  </div>
                  
                  <div class="bg-purple-50 border border-purple-200 p-4 rounded-lg">
                    <div class="text-purple-800 font-bold">Criado em</div>
                    <div class="text-sm text-purple-600">{{ formatDate(testLink.created_at) }}</div>
                  </div>

                  <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                    <div class="text-yellow-800 font-bold">Solicitações Vinculadas</div>
                    <div class="text-2xl font-bold text-yellow-600">{{ testLink.test_requests?.length || 0 }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Notas -->
            <div v-if="testLink.notes" class="mt-8">
              <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                Notas/Observações
              </h3>
              <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                <div class="text-gray-900 whitespace-pre-wrap">{{ testLink.notes }}</div>
              </div>
            </div>

            <!-- Histórico Recente -->
            <div v-if="testLink.test_requests && testLink.test_requests.length > 0" class="mt-8">
              <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                Últimas Solicitações ({{ testLink.test_requests.length }})
              </h3>
              <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefone</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Data</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="request in testLink.test_requests" :key="request.id">
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ request.name }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ formatPhone(request.phone) }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span :class="getStatusClass(request.status)" 
                              class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                          {{ getStatusText(request.status) }}
                        </span>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ formatDate(request.created_at) }}
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t">
              <Link :href="route('admin.test-links.index')" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Voltar à Lista
              </Link>
              
              <div class="flex space-x-4">
                <button @click="copyAllCredentials" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-copy mr-2"></i>Copiar Dados
                </button>

                <button @click="toggleStatus" 
                        :class="testLink.is_active ? 'bg-yellow-500 hover:bg-yellow-600' : 'bg-green-500 hover:bg-green-600'" 
                        class="text-white font-bold py-2 px-4 rounded">
                  <i :class="testLink.is_active ? 'fas fa-pause' : 'fas fa-play'" class="mr-2"></i>
                  {{ testLink.is_active ? 'Desativar' : 'Ativar' }}
                </button>
                
                <Link :href="route('admin.test-links.edit', testLink.id)" 
                      class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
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
          Tem certeza que deseja excluir o link "{{ testLink.name }}"? 
          Esta ação não pode ser desfeita e afetará {{ testLink.test_requests?.length || 0 }} solicitações vinculadas.
        </p>
        <div class="flex justify-end space-x-4">
          <SecondaryButton @click="deleteModalShow = false">
            Cancelar
          </SecondaryButton>
          <DangerButton @click="deleteLink" :disabled="processing">
            {{ processing ? 'Excluindo...' : 'Excluir' }}
          </DangerButton>
        </div>
      </div>
    </Modal>
  </AdminLayout>
</template>

<script setup>
import { ref } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
  testLink: Object
})

const deleteModalShow = ref(false)
const processing = ref(false)

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const formatPhone = (phone) => {
  if (!phone) return ''
  
  const cleaned = phone.replace(/\D/g, '')
  const match = cleaned.match(/^(\d{2})(\d{4,5})(\d{4})$/)
  if (match) {
    return `(${match[1]}) ${match[2]}-${match[3]}`
  }
  return phone
}

const getPriorityText = (priority) => {
  const texts = {
    1: 'Mais Alta',
    2: 'Alta', 
    3: 'Média',
    4: 'Baixa',
    5: 'Mais Baixa'
  }
  return texts[priority] || 'Desconhecida'
}

const getStatusClass = (status) => {
  switch (status) {
    case 'pending': return 'bg-yellow-100 text-yellow-800'
    case 'sent': return 'bg-green-100 text-green-800'
    case 'expired': return 'bg-red-100 text-red-800'
    default: return 'bg-gray-100 text-gray-800'
  }
}

const getStatusText = (status) => {
  switch (status) {
    case 'pending': return 'Pendente'
    case 'sent': return 'Enviado'
    case 'expired': return 'Expirado'
    default: return status
  }
}

const copyToClipboard = (text) => {
  navigator.clipboard.writeText(text).then(() => {
    alert('Copiado para a área de transferência!')
  })
}

const copyAllCredentials = () => {
  const credentialsText = [
    `Nome: ${props.testLink.name}`,
    `URL: ${props.testLink.url}`,
    props.testLink.username ? `Usuário: ${props.testLink.username}` : '',
    props.testLink.password ? `Senha: ${props.testLink.password}` : '',
    `Prioridade: ${props.testLink.priority}`,
    `Status: ${props.testLink.is_active ? 'Ativo' : 'Inativo'}`,
    `Tipo: ${props.testLink.is_adult ? 'Com Adulto' : 'Sem Adulto'}`
  ].filter(Boolean).join('\n')
  
  copyToClipboard(credentialsText)
}

const toggleStatus = () => {
  router.post(route('admin.test-links.toggle-status', props.testLink.id), {}, {
    preserveScroll: true,
    onSuccess: () => {
      // O status será atualizado automaticamente via Inertia
    }
  })
}

const confirmDelete = () => {
  deleteModalShow.value = true
}

const deleteLink = () => {
  processing.value = true
  
  router.delete(route('admin.test-links.destroy', props.testLink.id), {
    onSuccess: () => {
      router.visit(route('admin.test-links.index'))
    },
    onError: () => {
      processing.value = false
    }
  })
}
</script>