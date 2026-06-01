<template>
  <AdminLayout 
    page-title="Dashboard" 
    page-description="Visão geral das estatísticas do sistema"
  >
    <!-- Loading State -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
      <p class="mt-2 text-gray-300">Carregando...</p>
    </div>

    <!-- Dashboard Content -->
    <div v-else>
      <!-- Stats Grid -->
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <StatsCard
          title="Total de Leads"
          :value="dashboardData?.stats?.total_leads || 0"
          :change="dashboardData?.stats?.today_leads || 0"
          change-label="hoje"
          icon="UsersIcon"
          color="blue"
        />
        <StatsCard
          title="Visitantes"
          :value="dashboardData?.stats?.total_visitors || 0"
          :change="dashboardData?.stats?.today_visitors || 0"
          change-label="hoje"
          icon="ChartBarIcon"
          color="green"
        />
        <StatsCard
          title="Taxa de Conversão"
          :value="`${dashboardData?.stats?.conversion_rate || 0}%`"
          :change="dashboardData?.stats?.month_leads || 0"
          change-label="leads este mês"
          icon="TrendingUpIcon"
          color="yellow"
        />
        <StatsCard
          title="Posts do Blog"
          :value="dashboardData?.stats?.total_posts || 0"
          change="0"
          change-label="este mês"
          icon="DocumentTextIcon"
          color="purple"
        />
      </div>

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Leads by State Chart -->
        <div class="bg-gradient-to-br from-gray-900 via-black to-gray-800 rounded-2xl shadow-2xl border border-red-600/30 p-6">
          <h3 class="text-lg font-medium text-white mb-4">
            Leads por Estado
          </h3>
          <div v-if="dashboardData?.charts?.leads_by_state?.length > 0">
            <canvas ref="stateChart" class="max-h-64"></canvas>
          </div>
          <div v-else class="text-center py-8 text-gray-400">
            Nenhum dado disponível
          </div>
        </div>

        <!-- Visitors by Device Chart -->
        <div class="bg-gradient-to-br from-gray-900 via-black to-gray-800 rounded-2xl shadow-2xl border border-red-600/30 p-6">
          <h3 class="text-lg font-medium text-white mb-4">
            Visitantes por Dispositivo
          </h3>
          <div v-if="dashboardData?.charts?.visitors_by_device?.length > 0">
            <canvas ref="deviceChart" class="max-h-64"></canvas>
          </div>
          <div v-else class="text-center py-8 text-gray-400">
            Nenhum dado disponível
          </div>
        </div>
      </div>

      <!-- Daily Visitors Chart -->
      <div class="mt-8 bg-gradient-to-br from-gray-900 via-black to-gray-800 rounded-2xl shadow-2xl border border-red-600/30 p-6">
        <h3 class="text-lg font-medium text-white mb-4">
          Visitantes Diários (Últimos 30 dias)
        </h3>
        <div v-if="dashboardData?.charts?.daily_visitors?.length > 0">
          <canvas ref="dailyChart" class="max-h-80"></canvas>
        </div>
        <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
          Nenhum dado disponível
        </div>
      </div>

      <!-- Recent Leads -->
      <div class="mt-8 bg-gradient-to-br from-gray-900 via-black to-gray-800 rounded-2xl shadow-2xl border border-red-600/30">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-medium text-white">
            Leads Recentes
          </h3>
        </div>
        
        <div v-if="dashboardData?.recent_leads?.length > 0">
          <!-- Desktop Table (hidden on mobile) -->
          <div class="hidden md:block overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Nome
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Telefone
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Cidade
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Interesse
                  </th>
                  <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Data
                  </th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                <tr v-for="lead in dashboardData.recent_leads" :key="lead.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ lead.name }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                    {{ lead.phone }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                    {{ lead.city }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                    {{ lead.interest }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-300">
                    {{ formatDate(lead.created_at) }}
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          <!-- Mobile Cards (visible only on mobile) -->
          <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
            <div v-for="lead in dashboardData.recent_leads" :key="'mobile-' + lead.id" class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
              <!-- Header do Card -->
              <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-white dark:text-white">
                  {{ lead.name }}
                </h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                  {{ lead.interest }}
                </span>
              </div>

              <!-- Informações do Lead -->
              <div class="space-y-2">
                <!-- Telefone -->
                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                  </svg>
                  <span class="text-white dark:text-white">{{ lead.phone }}</span>
                </div>

                <!-- Localização -->
                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                  </svg>
                  <span class="text-white dark:text-white">{{ lead.city }}</span>
                </div>

                <!-- Data -->
                <div class="flex items-center text-sm">
                  <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                  </svg>
                  <span class="text-white dark:text-white">{{ formatDate(lead.created_at) }}</span>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <div v-else class="text-center py-8 text-gray-500 dark:text-gray-400">
          Nenhum lead recente
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, onUnmounted, nextTick } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/Admin/StatsCard.vue'
import { Chart, registerables } from 'chart.js'

Chart.register(...registerables)

const loading = ref(true)
const dashboardData = ref(null)

// Chart refs
const stateChart = ref(null)
const deviceChart = ref(null)
const dailyChart = ref(null)

// Chart instances
let stateChartInstance = null
let deviceChartInstance = null
let dailyChartInstance = null

const fetchDashboardData = async () => {
  try {
    const response = await fetch('/api/admin/dashboard', {
      method: 'GET',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      }
    })
    
    if (response.ok) {
      const data = await response.json()
      dashboardData.value = data
      await nextTick()
      // Wait a bit more to ensure DOM is fully rendered
      setTimeout(initializeCharts, 200)
    } else {
      console.error('Erro na resposta:', response.status, response.statusText)
    }
  } catch (error) {
    console.error('Erro ao carregar dados do dashboard:', error)
  } finally {
    loading.value = false
  }
}

const initializeCharts = () => {
  if (dashboardData.value?.charts) {
    initStateChart()
    initDeviceChart()
    initDailyChart()
  }
}

const initStateChart = () => {
  if (!dashboardData.value?.charts?.leads_by_state?.length) {
    return
  }
  
  if (!stateChart.value) {
    setTimeout(initStateChart, 100)
    return
  }
  
  // Destroy existing chart if it exists
  if (stateChartInstance) {
    stateChartInstance.destroy()
  }
  
  const data = dashboardData.value.charts.leads_by_state
  
  stateChartInstance = new Chart(stateChart.value, {
    type: 'doughnut',
    data: {
      labels: data.map(item => item.state || 'Não informado'),
      datasets: [{
        data: data.map(item => item.count),
        backgroundColor: [
          '#EF4444', '#F97316', '#EAB308', '#22C55E', 
          '#3B82F6', '#8B5CF6', '#EC4899', '#6B7280'
        ]
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  })
}

const initDeviceChart = () => {
  if (!dashboardData.value?.charts?.visitors_by_device?.length) {
    return
  }
  
  if (!deviceChart.value) {
    setTimeout(initDeviceChart, 100)
    return
  }
  
  // Destroy existing chart if it exists
  if (deviceChartInstance) {
    deviceChartInstance.destroy()
  }
  
  const data = dashboardData.value.charts.visitors_by_device
  
  deviceChartInstance = new Chart(deviceChart.value, {
    type: 'pie',
    data: {
      labels: data.map(item => {
        const deviceMap = {
          'mobile': 'Mobile',
          'desktop': 'Desktop',
          'tablet': 'Tablet'
        }
        return deviceMap[item.device_type] || item.device_type
      }),
      datasets: [{
        data: data.map(item => item.count),
        backgroundColor: ['#22C55E', '#3B82F6', '#F97316']
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: {
          position: 'bottom'
        }
      }
    }
  })
}

const initDailyChart = () => {
  if (!dashboardData.value?.charts?.daily_visitors?.length) {
    return
  }
  
  if (!dailyChart.value) {
    setTimeout(initDailyChart, 100)
    return
  }
  
  // Destroy existing chart if it exists
  if (dailyChartInstance) {
    dailyChartInstance.destroy()
  }
  
  const data = dashboardData.value.charts.daily_visitors
  
  dailyChartInstance = new Chart(dailyChart.value, {
    type: 'line',
    data: {
      labels: data.map(item => new Date(item.date).toLocaleDateString('pt-BR')),
      datasets: [{
        label: 'Visitantes',
        data: data.map(item => item.count),
        borderColor: '#EF4444',
        backgroundColor: 'rgba(239, 68, 68, 0.1)',
        tension: 0.4,
        fill: true
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      scales: {
        y: {
          beginAtZero: true
        }
      },
      plugins: {
        legend: {
          display: false
        }
      }
    }
  })
}

const formatDate = (dateString) => {
  return new Date(dateString).toLocaleDateString('pt-BR', {
    day: '2-digit',
    month: '2-digit',
    year: 'numeric',
    hour: '2-digit',
    minute: '2-digit'
  })
}

onMounted(() => {
  fetchDashboardData()
})

// Cleanup charts on unmount
const cleanup = () => {
  if (stateChartInstance) stateChartInstance.destroy()
  if (deviceChartInstance) deviceChartInstance.destroy()  
  if (dailyChartInstance) dailyChartInstance.destroy()
}

onUnmounted(cleanup)
</script>