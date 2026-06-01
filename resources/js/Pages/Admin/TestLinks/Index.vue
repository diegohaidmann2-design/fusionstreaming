<template>
  <AdminLayout>
    <Head title="Gerenciar Links de Teste" />
    
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex justify-between items-center mb-6">
              <h2 class="text-2xl font-bold text-gray-800">Links de Teste</h2>
              <Link :href="route('admin.test-links.create')" 
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Novo Link
              </Link>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
              <div class="bg-green-100 border border-green-300 p-4 rounded-lg">
                <div class="text-green-800 font-bold">Ativos</div>
                <div class="text-2xl font-bold text-green-600">{{ activeCount }}</div>
              </div>
              <div class="bg-red-100 border border-red-300 p-4 rounded-lg">
                <div class="text-red-800 font-bold">Inativos</div>
                <div class="text-2xl font-bold text-red-600">{{ inactiveCount }}</div>
              </div>
              <div class="bg-blue-100 border border-blue-300 p-4 rounded-lg">
                <div class="text-blue-800 font-bold">Com Adulto</div>
                <div class="text-2xl font-bold text-blue-600">{{ adultCount }}</div>
              </div>
              <div class="bg-purple-100 border border-purple-300 p-4 rounded-lg">
                <div class="text-purple-800 font-bold">Sem Adulto</div>
                <div class="text-2xl font-bold text-purple-600">{{ nonAdultCount }}</div>
              </div>
            </div>

            <!-- Links Table -->
            <div class="overflow-x-auto">
              <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                  <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nome</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prioridade</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Uso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Último Uso</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Ações</th>
                  </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                  <tr v-for="link in testLinks.data" :key="link.id">
                    <td class="px-6 py-4 whitespace-nowrap">
                      <div class="text-sm font-medium text-gray-900">{{ link.name }}</div>
                      <div class="text-sm text-gray-500 max-w-xs truncate">{{ link.url }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <span :class="link.is_adult ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ link.is_adult ? 'Com Adulto' : 'Sem Adulto' }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ link.priority }}
                      </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                      <button @click="toggleStatus(link)" 
                              :class="link.is_active ? 'bg-green-500 hover:bg-green-600' : 'bg-red-500 hover:bg-red-600'" 
                              class="inline-flex px-3 py-1 text-xs font-medium text-white rounded-full">
                        {{ link.is_active ? 'Ativo' : 'Inativo' }}
                      </button>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                      {{ link.test_requests_count }} usos
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                      {{ link.last_used_at ? formatDate(link.last_used_at) : 'Nunca' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                      <div class="flex space-x-2">
                        <Link :href="route('admin.test-links.show', link.id)" 
                              class="text-blue-600 hover:text-blue-900">
                          Ver
                        </Link>
                        <Link :href="route('admin.test-links.edit', link.id)" 
                              class="text-green-600 hover:text-green-900">
                          Editar
                        </Link>
                        <button @click="confirmDelete(link)" 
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
                Mostrando {{ testLinks.from }} até {{ testLinks.to }} de {{ testLinks.total }} resultados
              </div>
              <div class="flex space-x-2">
                <Link v-for="(link, key) in testLinks.links" :key="key" 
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

    <!-- Delete Confirmation Modal -->
    <Modal :show="deleteModalShow" @close="deleteModalShow = false">
      <div class="p-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">
          Confirmar Exclusão
        </h3>
        <p class="text-gray-600 mb-6">
          Tem certeza que deseja excluir o link "{{ deleteItem?.name }}"? 
          Esta ação não pode ser desfeita.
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
import { ref, computed } from 'vue'
import { Head, Link, useForm, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import Modal from '@/Components/Modal.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import DangerButton from '@/Components/DangerButton.vue'

const props = defineProps({
  testLinks: Object
})

const deleteModalShow = ref(false)
const deleteItem = ref(null)
const processing = ref(false)

const activeCount = computed(() => 
  props.testLinks.data.filter(link => link.is_active).length
)

const inactiveCount = computed(() => 
  props.testLinks.data.filter(link => !link.is_active).length
)

const adultCount = computed(() => 
  props.testLinks.data.filter(link => link.is_adult).length
)

const nonAdultCount = computed(() => 
  props.testLinks.data.filter(link => !link.is_adult).length
)

const formatDate = (date) => {
  return new Date(date).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

const toggleStatus = (link) => {
  router.post(route('admin.test-links.toggle-status', link.id), {}, {
    preserveScroll: true
  })
}

const confirmDelete = (link) => {
  deleteItem.value = link
  deleteModalShow.value = true
}

const deleteLink = () => {
  processing.value = true
  
  router.delete(route('admin.test-links.destroy', deleteItem.value.id), {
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