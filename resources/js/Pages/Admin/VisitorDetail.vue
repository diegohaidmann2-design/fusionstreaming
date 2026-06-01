<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header com informações do IP -->
      <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white">
        <div class="flex items-center justify-between">
          <div>
            <h1 class="text-3xl font-bold">Histórico do Visitante</h1>
            <p class="mt-2 text-red-100">IP: {{ ip_address }}</p>
          </div>
          <Link
            href="/admin/visitors"
            class="inline-flex items-center px-4 py-2 bg-white/20 text-white rounded-xl hover:bg-white/30 transition-all duration-200"
          >
            <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
            </svg>
            Voltar
          </Link>
        </div>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <StatsCard
          title="Total de Acessos"
          :value="safeStats.total_visits"
          changeLabel="acessos registrados"
          icon="EyeIcon"
          color="blue"
        />
        <StatsCard
          title="Páginas Únicas"
          :value="safeStats.unique_pages"
          changeLabel="páginas diferentes"
          icon="DocumentTextIcon"
          color="green"
        />
        <StatsCard
          title="Primeira Visita"
          :value="formatDateShort(safeStats.first_visit)"
          changeLabel="primeiro acesso"
          icon="CalendarIcon"
          color="purple"
        />
        <StatsCard
          title="Última Visita"
          :value="formatDateShort(safeStats.last_visit)"
          changeLabel="último acesso"
          icon="ClockIcon"
          color="yellow"
        />
      </div>

      <!-- Páginas mais visitadas -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Páginas Mais Visitadas</h3>
        <div class="space-y-3">
          <div v-for="page in safeStats.pages_count" :key="page.page_visited" class="flex items-center justify-between">
            <div class="flex-1">
              <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                {{ page.page_visited || 'Página não identificada' }}
              </div>
            </div>
            <div class="flex items-center">
              <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                {{ page.count }} {{ page.count == 1 ? 'acesso' : 'acessos' }}
              </span>
            </div>
          </div>
        </div>
      </div>

      <!-- Histórico detalhado -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Histórico Completo de Acessos</h3>
          <p class="text-sm text-gray-500 dark:text-gray-400">Todas as páginas visitadas por este IP</p>
        </div>
        
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Data/Hora
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Página Visitada
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Localização
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Dispositivo
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  User Agent
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
              <tr v-if="safeVisits.length === 0">
                <td colspan="5" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  <div class="flex flex-col items-center">
                    <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    <p class="text-lg font-medium">Nenhum histórico encontrado</p>
                    <p class="text-sm">Este IP ainda não possui registros de acesso</p>
                  </div>
                </td>
              </tr>
              <tr v-for="visit in safeVisits" :key="visit.id" class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                  {{ formatDate(visit.visited_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ visit.page_visited || 'Página não identificada' }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 dark:text-gray-100">{{ visit.city || 'N/A' }}</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ visit.country || 'N/A' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <DeviceIcon :device="visit.device_type || 'desktop'" class="h-5 w-5 mr-2" />
                    <div>
                      <div class="text-sm text-gray-900 dark:text-gray-100">{{ visit.device_type || 'N/A' }}</div>
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ visit.browser || 'N/A' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400 max-w-xs truncate">
                  {{ visit.user_agent || 'N/A' }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="safePagination.total > 0" class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
          <div class="flex items-center justify-between">
            <div class="flex-1 flex justify-between sm:hidden">
              <button
                @click="goToPage(safePagination.current_page - 1)"
                :disabled="safePagination.current_page === 1"
                class="relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50"
              >
                Anterior
              </button>
              <button
                @click="goToPage(safePagination.current_page + 1)"
                :disabled="safePagination.current_page === safePagination.last_page"
                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50"
              >
                Próximo
              </button>
            </div>
            <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
              <div>
                <p class="text-sm text-gray-700 dark:text-gray-300">
                  Mostrando
                  <span class="font-medium">{{ paginationStart }}</span>
                  até
                  <span class="font-medium">{{ paginationEnd }}</span>
                  de
                  <span class="font-medium">{{ safePagination.total }}</span>
                  acessos
                </p>
              </div>
              <div>
                <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                  <button
                    @click="goToPage(safePagination.current_page - 1)"
                    :disabled="safePagination.current_page === 1"
                    class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50"
                  >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                  </button>
                  <button
                    v-for="page in visiblePageNumbers"
                    :key="page"
                    @click="goToPage(page)"
                    :class="[
                      'relative inline-flex items-center px-4 py-2 border text-sm font-medium',
                      page === safePagination.current_page
                        ? 'z-10 bg-red-50 dark:bg-red-900 border-red-500 text-red-600 dark:text-red-400'
                        : 'bg-white dark:bg-gray-700 border-gray-300 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-600',
                      typeof page === 'string' ? 'cursor-default' : 'cursor-pointer'
                    ]"
                    :disabled="typeof page === 'string'"
                  >
                    {{ page }}
                  </button>
                  <button
                    @click="goToPage(safePagination.current_page + 1)"
                    :disabled="safePagination.current_page === safePagination.last_page"
                    class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm font-medium text-gray-500 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50"
                  >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                  </button>
                </nav>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed } from 'vue'
import { router, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/Admin/StatsCard.vue'
import DeviceIcon from '@/Components/Admin/DeviceIcon.vue'

const props = defineProps({
  visits: Object,
  stats: Object,
  ip_address: String
})

// Safe computed properties
const safeVisits = computed(() => {
  try {
    if (!props?.visits?.data) return []
    if (!Array.isArray(props.visits.data)) return []
    return props.visits.data
  } catch (error) {
    console.warn('Error accessing visits data:', error)
    return []
  }
})

const safePagination = computed(() => {
  try {
    const defaultPagination = {
      current_page: 1,
      last_page: 1,
      per_page: 50,
      total: 0
    }
    
    if (!props?.visits) return defaultPagination
    
    return {
      current_page: Number(props.visits.current_page) || 1,
      last_page: Number(props.visits.last_page) || 1,
      per_page: Number(props.visits.per_page) || 50,
      total: Number(props.visits.total) || 0
    }
  } catch (error) {
    console.warn('Error accessing pagination data:', error)
    return { current_page: 1, last_page: 1, per_page: 50, total: 0 }
  }
})

const safeStats = computed(() => {
  try {
    const defaultStats = {
      total_visits: 0,
      unique_pages: 0,
      first_visit: null,
      last_visit: null,
      pages_count: []
    }
    
    if (!props?.stats || typeof props.stats !== 'object') return defaultStats
    
    return {
      total_visits: Number(props.stats.total_visits) || 0,
      unique_pages: Number(props.stats.unique_pages) || 0,
      first_visit: props.stats.first_visit || null,
      last_visit: props.stats.last_visit || null,
      pages_count: Array.isArray(props.stats.pages_count) ? props.stats.pages_count : []
    }
  } catch (error) {
    console.warn('Error accessing stats data:', error)
    return { total_visits: 0, unique_pages: 0, first_visit: null, last_visit: null, pages_count: [] }
  }
})

// Computed para paginação segura
const paginationStart = computed(() => {
  try {
    const start = ((safePagination.value.current_page - 1) * safePagination.value.per_page) + 1
    return Math.max(1, start)
  } catch (error) {
    return 1
  }
})

const paginationEnd = computed(() => {
  try {
    const end = safePagination.value.current_page * safePagination.value.per_page
    return Math.min(end, safePagination.value.total)
  } catch (error) {
    return 0
  }
})

const visiblePageNumbers = computed(() => {
  try {
    const pages = []
    const total = safePagination.value.last_page
    const current = safePagination.value.current_page
    
    if (!total || total < 1) return [1]
    
    if (total <= 7) {
      for (let i = 1; i <= total; i++) {
        pages.push(i)
      }
    } else {
      if (current <= 4) {
        for (let i = 1; i <= Math.min(5, total); i++) {
          pages.push(i)
        }
        if (total > 5) {
          pages.push('...')
          pages.push(total)
        }
      } else if (current >= total - 3) {
        pages.push(1)
        pages.push('...')
        for (let i = Math.max(total - 4, 1); i <= total; i++) {
          pages.push(i)
        }
      } else {
        pages.push(1)
        pages.push('...')
        for (let i = current - 1; i <= current + 1; i++) {
          pages.push(i)
        }
        pages.push('...')
        pages.push(total)
      }
    }
    
    return pages
  } catch (error) {
    console.warn('Error computing visible pages:', error)
    return [1]
  }
})

// Methods
const formatDate = (dateString) => {
  try {
    if (!dateString) return 'N/A'
    const date = new Date(dateString)
    if (isNaN(date.getTime())) return 'Data inválida'
    
    return date.toLocaleDateString('pt-BR', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric',
      hour: '2-digit',
      minute: '2-digit'
    })
  } catch (error) {
    console.warn('Error formatting date:', error)
    return 'N/A'
  }
}

const formatDateShort = (dateString) => {
  try {
    if (!dateString) return 'N/A'
    const date = new Date(dateString)
    if (isNaN(date.getTime())) return 'N/A'
    
    return date.toLocaleDateString('pt-BR', {
      day: '2-digit',
      month: '2-digit',
      year: 'numeric'
    })
  } catch (error) {
    console.warn('Error formatting date:', error)
    return 'N/A'
  }
}

const goToPage = (page) => {
  try {
    if (typeof page === 'number' && page >= 1 && page <= safePagination.value.last_page) {
      router.get(route('admin.visitor.detail', props.ip_address), { page }, {
        preserveState: true,
        replace: true
      })
    }
  } catch (error) {
    console.error('Error navigating to page:', error)
  }
}
</script>