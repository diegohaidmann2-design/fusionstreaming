<template>
  <AdminLayout>
    <Head title="Solicitações de Teste" />
    
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex justify-between items-center mb-6">
              <h2 class="text-2xl font-bold text-gray-800">Solicitações de Teste</h2>
              <button @click="exportData" 
                      class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                <i class="fas fa-download mr-2"></i>Exportar
              </button>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
              <div class="bg-blue-100 border border-blue-300 p-4 rounded-lg">
                <div class="text-blue-800 font-bold">Total</div>
                <div class="text-2xl font-bold text-blue-600">{{ stats.total }}</div>
              </div>
              <div class="bg-yellow-100 border border-yellow-300 p-4 rounded-lg">
                <div class="text-yellow-800 font-bold">Pendentes</div>
                <div class="text-2xl font-bold text-yellow-600">{{ stats.pending }}</div>
              </div>
              <div class="bg-green-100 border border-green-300 p-4 rounded-lg">
                <div class="text-green-800 font-bold">Enviados</div>
                <div class="text-2xl font-bold text-green-600">{{ stats.sent }}</div>
              </div>
              <div class="bg-red-100 border border-red-300 p-4 rounded-lg">
                <div class="text-red-800 font-bold">Expirados</div>
                <div class="text-2xl font-bold text-red-600">{{ stats.expired }}</div>
              </div>
            </div>

            <!-- Filters -->
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
              <h3 class="text-lg font-semibold mb-4">Filtros</h3>
              <form @submit.prevent="applyFilters" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <div>
                  <InputLabel for="search" value="Buscar" />
                  <TextInput
                    id="search"
                    type="text"
                    class="mt-1 block w-full"
                    v-model="filterForm.search"
                    placeholder="Nome, telefone ou email..."
                  />
                </div>
                
                <div>
                  <InputLabel for="status" value="Status" />
                  <select 
                    id="status"
                    v-model="filterForm.status"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                  >
                    <option value="">Todos</option>
                    <option value="pending">Pendente</option>
                    <option value="sent">Enviado</option>
                    <option value="expired">Expirado</option>
                  </select>
                </div>

                <div>
                  <InputLabel for="test_type" value="Tipo" />
                  <select 
                    id="test_type"
                    v-model="filterForm.test_type"
                    class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                  >
                    <option value="">Todos</option>
                    <option value="sem_adulto">Sem Adulto</option>
                    <option value="com_adulto">Com Adulto</option>
                  </select>
                </div>

                <div>
                  <InputLabel for="date_from" value="Data Início" />
                  <TextInput
                    id="date_from"
                    type="date"
                    class="mt-1 block w-full"
                    v-model="filterForm.date_from"
                  />
                </div>

                <div class="flex items-end">
                  <div class="flex space-x-2 w-full">
                    <PrimaryButton type="submit" class="flex-1">
                      Filtrar
                    </PrimaryButton>
                    <SecondaryButton @click="clearFilters" type="button">
                      Limpar
                    </SecondaryButton>
                  </div>
                </div>
              </form>
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Cliente</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contato</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Data</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="request in testRequests.data" :key="request.id">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900">{{ request.name }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm text-gray-900">{{ formatPhone(request.phone) }}</div>
                      <div v-if="request.email" class="text-sm text-gray-500">{{ request.email }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="request.test_type === 'com_adulto' ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ request.test_type === 'com_adulto' ? 'Com Adulto' : 'Sem Adulto' }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div v-if="request.test_link" class="text-sm text-gray-900">
                        {{ request.test_link.name }}
                      </div>
                      <div v-else class="text-sm text-gray-500">-</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="getStatusClass(request.status)" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ getStatusText(request.status) }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      <div>{{ formatDate(request.created_at) }}</div>
                      <div v-if="request.expires_at" class="text-xs">
                        Expira: {{ formatDate(request.expires_at) }}
                      </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 font-mono">
                      {{ request.ip_address }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <div class="flex space-x-2">
                        <Link :href="route('admin.test-requests.show', request.id)" 
                              class="text-blue-600 hover:text-blue-900">
                          Ver
                        </Link>
                        <button @click="confirmDelete(request)" 
                                class="text-red-600 hover:text-red-900">
                          Excluir
                        </button>
                      </div>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6 flex justify-between items-center">
              <div class="text-sm text-gray-700">
                Mostrando {{ testRequests.from }} até {{ testRequests.to }} de {{ testRequests.total }} resultados
              </div>
              <div class="flex space-x-2">
                <Link v-for="(link, key) in testRequests.links" :key="key" 
                      :href="link.url" 
                      :class="link.active ? 'bg-blue-500 text-white' : 'bg-white text-gray-700 hover:bg-gray-50'" 
                      class="px-3 py-2 border border-gray-300 text-sm rounded-md"
                      v-html="link.label">
                </Link>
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
import { ref, reactive } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputError from '@/Components/InputError.vue'
import InputLabel from '@/Components/InputLabel.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'
import TextInput from '@/Components/TextInput.vue'
import Modal from '@/Components/Modal.vue'

const props = defineProps({
  testRequests: Object,
  filters: Object,
  stats: Object
})

const deleteModalShow = ref(false)
const deleteItem = ref(null)
const processing = ref(false)

const filterForm = reactive({
  search: props.filters.search || '',
  status: props.filters.status || '',
  test_type: props.filters.test_type || '',
  date_from: props.filters.date_from || '',
  date_to: props.filters.date_to || ''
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
  
  // Formato brasileiro: (11) 99999-9999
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

const applyFilters = () => {
  router.get(route('admin.test-requests.index'), filterForm, {
    preserveState: true
  })
}

const clearFilters = () => {
  Object.keys(filterForm).forEach(key => {
    filterForm[key] = ''
  })
  applyFilters()
}

const exportData = () => {
  // Implementar exportação
  alert('Funcionalidade de exportação em desenvolvimento')
}

const confirmDelete = (request) => {
  deleteItem.value = request
  deleteModalShow.value = true
}

const deleteRequest = () => {
  processing.value = true
  
  router.delete(route('admin.test-requests.destroy', deleteItem.value.id), {
    onSuccess: () => {
      deleteModalShow.value = false
      deleteItem.value = null
      processing.value = false
    },
    onError: () => {
      processing.value = false
    }
  })
}
</script>