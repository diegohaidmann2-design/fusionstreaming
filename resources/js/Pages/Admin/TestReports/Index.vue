<template>
  <AdminLayout>
    <Head title="Relatórios de Teste" />
    
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 text-gray-900">
            <div class="flex justify-between items-center mb-6">
              <h2 class="text-2xl font-bold text-gray-800">Relatórios de Teste</h2>
              <div class="flex space-x-2">
                <button @click="exportReport" 
                        class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-download mr-2"></i>Exportar CSV
                </button>
                <button @click="refreshData" 
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                  <i class="fas fa-sync-alt mr-2"></i>Atualizar
                </button>
              </div>
            </div>

            <!-- Filtros de Período -->
            <div class="bg-gray-50 p-4 rounded-lg mb-6">
              <form @submit.prevent="applyFilters" class="flex items-end space-x-4">
                <div>
                  <InputLabel for="date_from" value="Data Início" />
                  <TextInput
                    id="date_from"
                    type="date"
                    class="mt-1 block w-full"
                    v-model="filterForm.date_from"
                  />
                </div>
                <div>
                  <InputLabel for="date_to" value="Data Fim" />
                  <TextInput
                    id="date_to"
                    type="date"
                    class="mt-1 block w-full"
                    v-model="filterForm.date_to"
                  />
                </div>
                <PrimaryButton type="submit">
                  Aplicar Filtros
                </PrimaryButton>
              </form>
            </div>

            <!-- Cards de Estatísticas Gerais -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
              <div class="bg-blue-100 border border-blue-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-chart-line text-2xl text-blue-600 mr-4"></i>
                  <div>
                    <div class="text-blue-800 font-bold">Total de Solicitações</div>
                    <div class="text-2xl font-bold text-blue-600">{{ stats.total_requests }}</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-green-100 border border-green-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-users text-2xl text-green-600 mr-4"></i>
                  <div>
                    <div class="text-green-800 font-bold">IPs Únicos</div>
                    <div class="text-2xl font-bold text-green-600">{{ stats.unique_ips }}</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-purple-100 border border-purple-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-percentage text-2xl text-purple-600 mr-4"></i>
                  <div>
                    <div class="text-purple-800 font-bold">Taxa de Conversão</div>
                    <div class="text-2xl font-bold text-purple-600">{{ stats.conversion_rate }}%</div>
                  </div>
                </div>
              </div>
              
              <div class="bg-yellow-100 border border-yellow-300 p-6 rounded-lg">
                <div class="flex items-center">
                  <i class="fas fa-calendar-day text-2xl text-yellow-600 mr-4"></i>
                  <div>
                    <div class="text-yellow-800 font-bold">Média por Dia</div>
                    <div class="text-2xl font-bold text-yellow-600">{{ stats.avg_requests_per_day }}</div>
                  </div>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
              <!-- Gráfico por Tipo de Teste -->
              <div class="bg-white p-6 border rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Solicitações por Tipo</h3>
                <div class="space-y-4">
                  <div class="flex items-center justify-between">
                    <span class="text-green-600 font-medium">Sem Conteúdo Adulto</span>
                    <div class="flex items-center">
                      <div class="bg-green-200 rounded-full h-4 w-32 mr-3">
                        <div class="bg-green-500 h-4 rounded-full" 
                             :style="{ width: getPercentage(testTypeStats.sem_adulto || 0) + '%' }"></div>
                      </div>
                      <span class="text-sm font-bold">{{ testTypeStats.sem_adulto || 0 }}</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-red-600 font-medium">Com Conteúdo Adulto</span>
                    <div class="flex items-center">
                      <div class="bg-red-200 rounded-full h-4 w-32 mr-3">
                        <div class="bg-red-500 h-4 rounded-full" 
                             :style="{ width: getPercentage(testTypeStats.com_adulto || 0) + '%' }"></div>
                      </div>
                      <span class="text-sm font-bold">{{ testTypeStats.com_adulto || 0 }}</span>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Gráfico por Status -->
              <div class="bg-white p-6 border rounded-lg">
                <h3 class="text-lg font-semibold mb-4">Status das Solicitações</h3>
                <div class="space-y-4">
                  <div class="flex items-center justify-between">
                    <span class="text-yellow-600 font-medium">Pendente</span>
                    <div class="flex items-center">
                      <div class="bg-yellow-200 rounded-full h-4 w-32 mr-3">
                        <div class="bg-yellow-500 h-4 rounded-full" 
                             :style="{ width: getStatusPercentage(statusStats.pending || 0) + '%' }"></div>
                      </div>
                      <span class="text-sm font-bold">{{ statusStats.pending || 0 }}</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-green-600 font-medium">Enviado</span>
                    <div class="flex items-center">
                      <div class="bg-green-200 rounded-full h-4 w-32 mr-3">
                        <div class="bg-green-500 h-4 rounded-full" 
                             :style="{ width: getStatusPercentage(statusStats.sent || 0) + '%' }"></div>
                      </div>
                      <span class="text-sm font-bold">{{ statusStats.sent || 0 }}</span>
                    </div>
                  </div>
                  <div class="flex items-center justify-between">
                    <span class="text-red-600 font-medium">Expirado</span>
                    <div class="flex items-center">
                      <div class="bg-red-200 rounded-full h-4 w-32 mr-3">
                        <div class="bg-red-500 h-4 rounded-full" 
                             :style="{ width: getStatusPercentage(statusStats.expired || 0) + '%' }"></div>
                      </div>
                      <span class="text-sm font-bold">{{ statusStats.expired || 0 }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Top Links Utilizados -->
            <div class="mt-8 bg-white p-4 sm:p-6 border rounded-lg">
              <h3 class="text-lg font-semibold mb-4">Links Mais Utilizados</h3>
              
              <!-- Desktop Table -->
              <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nome</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tipo</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Usos no Período</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="link in topLinks" :key="link.id">
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ link.name }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span :class="link.is_adult ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                              class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                          {{ link.is_adult ? 'Com Adulto' : 'Sem Adulto' }}
                        </span>
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ link.test_requests_count }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap">
                        <span :class="link.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                              class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                          {{ link.is_active ? 'Ativo' : 'Inativo' }}
                        </span>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <!-- Mobile Cards -->
              <div class="md:hidden space-y-4">
                <div v-for="link in topLinks" :key="link.id" class="bg-gray-50 p-4 rounded-lg border">
                  <div class="flex justify-between items-start mb-2">
                    <h4 class="font-medium text-gray-900 text-sm">{{ link.name }}</h4>
                    <span :class="link.is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'" 
                          class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                      {{ link.is_active ? 'Ativo' : 'Inativo' }}
                    </span>
                  </div>
                  <div class="flex justify-between items-center">
                    <div class="flex items-center space-x-2">
                      <span class="text-xs text-gray-500">Tipo:</span>
                      <span :class="link.is_adult ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800'" 
                            class="inline-flex px-2 py-1 text-xs font-medium rounded-full">
                        {{ link.is_adult ? 'Com Adulto' : 'Sem Adulto' }}
                      </span>
                    </div>
                    <div class="text-right">
                      <span class="text-xs text-gray-500">Usos:</span>
                      <span class="ml-1 font-medium text-gray-900">{{ link.test_requests_count }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Top IPs -->
            <div class="mt-8 bg-white p-4 sm:p-6 border rounded-lg">
              <h3 class="text-lg font-semibold mb-4">IPs com Mais Solicitações</h3>
              
              <!-- Desktop Table -->
              <div class="hidden md:block overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                  <thead class="bg-gray-50">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">IP Address</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Total de Solicitações</th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">% do Total</th>
                    </tr>
                  </thead>
                  <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="ip in topIps" :key="ip.ip_address">
                      <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                        {{ ip.ip_address }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ip.total }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                        {{ ((ip.total / stats.total_requests) * 100).toFixed(1) }}%
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
              
              <!-- Mobile Cards -->
              <div class="md:hidden space-y-4">
                <div v-for="ip in topIps" :key="ip.ip_address" class="bg-gray-50 p-4 rounded-lg border">
                  <div class="flex justify-between items-center mb-2">
                    <h4 class="font-mono text-sm font-medium text-gray-900">{{ ip.ip_address }}</h4>
                    <span class="bg-blue-100 text-blue-800 inline-flex px-2 py-1 text-xs font-medium rounded-full">
                      {{ ((ip.total / stats.total_requests) * 100).toFixed(1) }}%
                    </span>
                  </div>
                  <div class="flex justify-between items-center">
                    <span class="text-xs text-gray-500">Total de Solicitações:</span>
                    <span class="font-medium text-gray-900">{{ ip.total }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, reactive, computed } from 'vue'
import { Head, router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import InputLabel from '@/Components/InputLabel.vue'
import TextInput from '@/Components/TextInput.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'

const props = defineProps({
  stats: Object,
  testTypeStats: Object,
  statusStats: Object,
  topIps: Array,
  topLinks: Array,
  dailyStats: Array,
  filters: Object
})

const filterForm = reactive({
  date_from: props.filters.date_from,
  date_to: props.filters.date_to
})

const totalTestTypes = computed(() => {
  return (props.testTypeStats.sem_adulto || 0) + (props.testTypeStats.com_adulto || 0)
})

const totalStatus = computed(() => {
  return (props.statusStats.pending || 0) + (props.statusStats.sent || 0) + (props.statusStats.expired || 0)
})

const getPercentage = (value) => {
  if (totalTestTypes.value === 0) return 0
  return (value / totalTestTypes.value) * 100
}

const getStatusPercentage = (value) => {
  if (totalStatus.value === 0) return 0
  return (value / totalStatus.value) * 100
}

const applyFilters = () => {
  router.get(route('admin.test-reports.index'), filterForm, {
    preserveState: true
  })
}

const exportReport = () => {
  window.open(
    route('admin.test-reports.export', filterForm),
    '_blank'
  )
}

const refreshData = () => {
  router.get(route('admin.test-reports.index'), filterForm, {
    preserveState: true,
    only: ['stats', 'testTypeStats', 'statusStats', 'topIps', 'topLinks', 'dailyStats']
  })
}
</script>