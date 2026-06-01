<template>
  <AdminLayout>
    <Head title="Detalhes da Solicitação" />
    
    <div class="py-12">
      <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex items-center mb-6">
              <Link :href="route('admin.test-requests.index')" 
                    class="text-gray-500 hover:text-gray-700 mr-4">
                <i class="fas fa-arrow-left"></i> Voltar
              </Link>
              <h2 class="text-2xl font-bold text-gray-800">Solicitação de Teste #{{ testRequest.id }}</h2>
            </div>

            <!-- Status Badge -->
            <div class="mb-6">
              <span :class="getStatusClass(testRequest.status)" 
                    class="inline-flex px-3 py-1 text-sm font-medium rounded-full">
                {{ getStatusText(testRequest.status) }}
              </span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
              <!-- Informações do Cliente -->
              <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                  Informações do Cliente
                </h3>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Nome</label>
                  <div class="text-lg text-gray-900">{{ testRequest.name }}</div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">WhatsApp</label>
                  <div class="text-lg text-gray-900">
                    {{ formatPhone(testRequest.phone) }}
                    <a :href="`https://wa.me/55${testRequest.phone}`" 
                       target="_blank"
                       class="ml-2 text-green-600 hover:text-green-800">
                      <i class="fab fa-whatsapp"></i>
                    </a>
                  </div>
                </div>
                
                <div v-if="testRequest.email">
                  <label class="block text-sm font-medium text-gray-700">E-mail</label>
                  <div class="text-lg text-gray-900">
                    {{ testRequest.email }}
                    <a :href="`mailto:${testRequest.email}`" 
                       class="ml-2 text-blue-600 hover:text-blue-800">
                      <i class="fas fa-envelope"></i>
                    </a>
                  </div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Tipo de Teste</label>
                  <span :class="testRequest.test_type === 'com_adulto' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                        class="inline-flex px-2 py-1 text-sm font-medium rounded-full mt-1">
                    {{ testRequest.test_type === 'com_adulto' ? 'Com Conteúdo Adulto' : 'Sem Conteúdo Adulto' }}
                  </span>
                </div>
              </div>

              <!-- Informações Técnicas -->
              <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-800 border-b pb-2">
                  Informações Técnicas
                </h3>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">IP Address</label>
                  <div class="text-lg text-gray-900 font-mono">{{ testRequest.ip_address }}</div>
                </div>
                
                <div>
                  <label class="block text-sm font-medium text-gray-700">Data da Solicitação</label>
                  <div class="text-lg text-gray-900">{{ formatDate(testRequest.created_at) }}</div>
                </div>
                
                <div v-if="testRequest.sent_at">
                  <label class="block text-sm font-medium text-gray-700">Data de Envio</label>
                  <div class="text-lg text-gray-900">{{ formatDate(testRequest.sent_at) }}</div>
                </div>
                
                <div v-if="testRequest.expires_at">
                  <label class="block text-sm font-medium text-gray-700">Data de Expiração</label>
                  <div class="text-lg text-gray-900">
                    {{ formatDate(testRequest.expires_at) }}
                    <span v-if="isExpired" class="ml-2 text-red-600 font-medium">(Expirado)</span>
                    <span v-else class="ml-2 text-green-600 font-medium">(Ativo)</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Link de Teste Usado -->
            <div v-if="testRequest.test_link" class="mt-8">
              <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                Link de Teste Utilizado
              </h3>
              
              <div class="bg-gray-50 p-4 rounded-lg">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700">Nome do Link</label>
                    <div class="text-base text-gray-900">{{ testRequest.test_link.name }}</div>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700">URL</label>
                    <div class="text-base text-gray-900 break-all">{{ testRequest.test_link.url }}</div>
                  </div>
                  
                  <div v-if="testRequest.test_link.username">
                    <label class="block text-sm font-medium text-gray-700">Usuário</label>
                    <div class="text-base text-gray-900 font-mono">{{ testRequest.test_link.username }}</div>
                  </div>
                  
                  <div v-if="testRequest.test_link.password">
                    <label class="block text-sm font-medium text-gray-700">Senha</label>
                    <div class="text-base text-gray-900 font-mono">{{ testRequest.test_link.password }}</div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Notas -->
            <div v-if="testRequest.notes" class="mt-8">
              <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                Notas
              </h3>
              <div class="bg-yellow-50 border border-yellow-200 p-4 rounded-lg">
                <div class="text-gray-900">{{ testRequest.notes }}</div>
              </div>
            </div>

            <!-- Dados do E-mail (se disponível) -->
            <div v-if="testRequest.email_data && Object.keys(testRequest.email_data).length > 0" class="mt-8">
              <h3 class="text-lg font-semibold text-gray-800 border-b pb-2 mb-4">
                Dados do E-mail Enviado
              </h3>
              <div class="bg-blue-50 border border-blue-200 p-4 rounded-lg">
                <pre class="text-sm text-gray-900">{{ JSON.stringify(testRequest.email_data, null, 2) }}</pre>
              </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-between mt-8 pt-6 border-t">
              <Link :href="route('admin.test-requests.index')" 
                    class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                Voltar à Lista
              </Link>
              
              <div class="flex space-x-4">
                <button @click="copyLinkData" 
                        v-if="testRequest.test_link"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-copy mr-2"></i>Copiar Dados
                </button>
                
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
          Tem certeza que deseja excluir esta solicitação de teste? 
          Esta ação não pode ser desfeita.
        </p>
        <div class="flex justify-end space-x-4">
          <SecondaryButton @click="deleteModalShow = false">
            Cancelar
          </SecondaryButton>
          <DangerButton @click="deleteRequest" :disabled="processing">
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
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
  testRequest: Object
})

const deleteModalShow = ref(false)
const processing = ref(false)

const isExpired = computed(() => {
  if (!props.testRequest.expires_at) return false
  return new Date(props.testRequest.expires_at) < new Date()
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

const formatPhone = (phone) => {
  if (!phone) return ''
  
  const cleaned = phone.replace(/\D/g, '')
  const match = cleaned.match(/^(\d{2})(\d{4,5})(\d{4})$/)
  if (match) {
    return `(${match[1]}) ${match[2]}-${match[3]}`
  }
  return phone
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

const copyLinkData = () => {
  if (!props.testRequest.test_link) return
  
  const linkData = [
    `URL: ${props.testRequest.test_link.url}`,
    props.testRequest.test_link.username ? `Usuário: ${props.testRequest.test_link.username}` : '',
    props.testRequest.test_link.password ? `Senha: ${props.testRequest.test_link.password}` : '',
  ].filter(Boolean).join('\n')
  
  navigator.clipboard.writeText(linkData).then(() => {
    alert('Dados copiados para a área de transferência!')
  })
}

const confirmDelete = () => {
  deleteModalShow.value = true
}

const deleteRequest = () => {
  processing.value = true
  
  router.delete(route('admin.test-requests.destroy', props.testRequest.id), {
    onSuccess: () => {
      router.visit(route('admin.test-requests.index'))
    },
    onError: () => {
      processing.value = false
    }
  })
}
</script>