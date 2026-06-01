<template>
  <AdminLayout>
    <div class="space-y-6">
      <!-- Header -->
      <div class="bg-gradient-to-r from-red-500 to-red-600 rounded-2xl p-6 text-white">
        <h1 class="text-3xl font-bold">Visitantes</h1>
        <p class="mt-2 text-red-100">Acompanhe o tráfego e comportamento dos visitantes do site</p>
      </div>

      <!-- Stats Cards -->
      <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
        <StatsCard
          title="Visitantes Únicos Hoje"
          :value="safeStats.unique_today"
          changeLabel="IPs únicos hoje"
          icon="UsersIcon"
          color="blue"
        />
        <StatsCard
          title="Visualizações Hoje"
          :value="safeStats.views_today"
          changeLabel="acessos hoje"
          icon="EyeIcon"
          color="green"
        />
        <StatsCard
          title="Visualizações Semana"
          :value="safeStats.views_week"
          changeLabel="últimos 7 dias"
          icon="ChartBarIcon"
          color="purple"
        />
        <StatsCard
          title="Visualizações Mês"
          :value="safeStats.views_month"
          changeLabel="últimos 30 dias"
          icon="TrendingUpIcon"
          color="yellow"
        />
      </div>

      <!-- Filters -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6">
        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
          <div class="flex flex-col sm:flex-row gap-4 flex-1">
            <div class="min-w-0 flex-1">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Buscar Visitante
              </label>
              <input
                :value="currentFilters.search || ''"
                @input="updateFilters('search', $event.target.value)"
                type="text"
                placeholder="IP, cidade, país..."
                class="w-full rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500"
              />
            </div>
            <div class="min-w-0">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Período
              </label>
              <select
                :value="currentFilters.period || ''"
                @change="updateFilters('period', $event.target.value)"
                class="rounded-xl border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white shadow-sm focus:border-red-500 focus:ring-red-500"
              >
                <option value="">Todos</option>
                <option value="today">Hoje</option>
                <option value="week">Esta Semana</option>
                <option value="month">Este Mês</option>
              </select>
            </div>
          </div>
          <div class="flex gap-3">
            <button
              @click="exportData"
              class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-500 to-red-600 text-white rounded-xl hover:from-red-600 hover:to-red-700 transition-all duration-200 transform hover:scale-105 shadow-lg"
            >
              <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Exportar CSV
            </button>
            <button
              @click="showClearAllModal = true"
              class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition-all duration-200 transform hover:scale-105 shadow-lg border border-red-500"
            >
              <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Limpar Todos
            </button>
          </div>
        </div>
      </div>

      <!-- Table -->
      <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
        <!-- Desktop Table (hidden on mobile) -->
        <div class="hidden md:block overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  IP / Visitante
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Localização
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Dispositivo
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Acessos / Páginas
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Última Visita
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Ações
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
              <tr v-if="safeVisitors.length === 0">
                <td colspan="6" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
                  <div class="flex flex-col items-center">
                    <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <p class="text-lg font-medium">Nenhum visitante encontrado</p>
                    <p class="text-sm">Navegue nas páginas do site para gerar dados de visitantes</p>
                  </div>
                </td>
              </tr>
              <tr v-for="visitor in safeVisitors" :key="visitor.ip_address" class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <div class="flex-shrink-0 h-10 w-10">
                      <div class="h-10 w-10 rounded-full bg-gradient-to-r from-red-400 to-red-600 flex items-center justify-center">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                      </div>
                    </div>
                    <div class="ml-4">
                      <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ visitor.ip_address || 'N/A' }}
                      </div>
                      <div class="text-sm text-gray-500 dark:text-gray-400">
                        Visitante único
                      </div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 dark:text-gray-100">{{ visitor.city || 'N/A' }}</div>
                  <div class="text-sm text-gray-500 dark:text-gray-400">{{ visitor.country || 'N/A' }}</div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <DeviceIcon :device="visitor.device_type || 'desktop'" class="h-5 w-5 mr-2" />
                    <div>
                      <div class="text-sm text-gray-900 dark:text-gray-100">{{ visitor.device_type || 'N/A' }}</div>
                      <div class="text-sm text-gray-500 dark:text-gray-400">{{ visitor.browser || 'N/A' }}</div>
                    </div>
                  </div>
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm text-gray-900 dark:text-gray-100">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                      {{ visitor.total_visits }} {{ visitor.total_visits == 1 ? 'acesso' : 'acessos' }}
                    </span>
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 max-w-xs truncate">
                    {{ visitor.pages_visited || 'Nenhuma página' }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ formatDate(visitor.last_visit) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <Link
                    :href="route('admin.visitor.detail', visitor.ip_address)"
                    class="inline-flex items-center px-3 py-1 border border-transparent text-sm leading-4 font-medium rounded-md text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 dark:bg-red-900 dark:text-red-200 dark:hover:bg-red-800 transition-colors"
                  >
                    <svg class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    Ver Histórico
                  </Link>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Mobile Cards (visible on mobile only) -->
        <div class="md:hidden">
          <div v-if="safeVisitors.length === 0" class="px-6 py-12 text-center text-gray-500 dark:text-gray-400">
            <div class="flex flex-col items-center">
              <svg class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
              </svg>
              <p class="text-lg font-medium">Nenhum visitante encontrado</p>
              <p class="text-sm">Navegue nas páginas do site para gerar dados de visitantes</p>
            </div>
          </div>
          
          <div v-for="visitor in safeVisitors" :key="visitor.ip_address" class="border-b border-gray-200 dark:border-gray-700 last:border-b-0">
            <div class="p-4 space-y-3">
              <!-- Header com IP e Avatar -->
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-red-400 to-red-600 flex items-center justify-center">
                      <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                      </svg>
                    </div>
                  </div>
                  <div class="ml-3">
                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                      {{ visitor.ip_address || 'N/A' }}
                    </div>
                    <div class="text-xs text-gray-500 dark:text-gray-400">
                      Visitante único
                    </div>
                  </div>
                </div>
                <Link
                  :href="route('admin.visitor.detail', visitor.ip_address)"
                  class="inline-flex items-center px-2 py-1 border border-transparent text-xs leading-4 font-medium rounded text-red-700 bg-red-100 hover:bg-red-200 focus:outline-none focus:ring-1 focus:ring-offset-1 focus:ring-red-500 dark:bg-red-900 dark:text-red-200 dark:hover:bg-red-800 transition-colors"
                >
                  <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                  </svg>
                  Ver
                </Link>
              </div>

              <!-- Informações em Grid -->
              <div class="grid grid-cols-2 gap-3 text-xs">
                <!-- Localização -->
                <div>
                  <div class="text-gray-500 dark:text-gray-400 font-medium mb-1">Localização</div>
                  <div class="text-gray-900 dark:text-gray-100">{{ visitor.city || 'N/A' }}</div>
                  <div class="text-gray-500 dark:text-gray-400">{{ visitor.country || 'N/A' }}</div>
                </div>

                <!-- Dispositivo -->
                <div>
                  <div class="text-gray-500 dark:text-gray-400 font-medium mb-1">Dispositivo</div>
                  <div class="flex items-center">
                    <DeviceIcon :device="visitor.device_type || 'desktop'" class="h-4 w-4 mr-1" />
                    <div>
                      <div class="text-gray-900 dark:text-gray-100">{{ visitor.device_type || 'N/A' }}</div>
                      <div class="text-gray-500 dark:text-gray-400">{{ visitor.browser || 'N/A' }}</div>
                    </div>
                  </div>
                </div>

                <!-- Acessos -->
                <div>
                  <div class="text-gray-500 dark:text-gray-400 font-medium mb-1">Acessos</div>
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200">
                    {{ visitor.total_visits }} {{ visitor.total_visits == 1 ? 'acesso' : 'acessos' }}
                  </span>
                </div>

                <!-- Última Visita -->
                <div>
                  <div class="text-gray-500 dark:text-gray-400 font-medium mb-1">Última Visita</div>
                  <div class="text-gray-900 dark:text-gray-100">{{ formatDate(visitor.last_visit) }}</div>
                </div>
              </div>

              <!-- Páginas Visitadas -->
              <div v-if="visitor.pages_visited">
                <div class="text-gray-500 dark:text-gray-400 font-medium text-xs mb-1">Páginas</div>
                <div class="text-xs text-gray-600 dark:text-gray-300 truncate">
                  {{ visitor.pages_visited }}
                </div>
              </div>
            </div>
          </div>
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
                  resultados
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

    <!-- Modal de Confirmação para Limpar Todos os Dados -->
    <div v-if="showClearAllModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showClearAllModal = false"></div>

        <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

        <div class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-2xl px-4 pt-5 pb-4 text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full sm:p-6">
          <div class="sm:flex sm:items-start">
            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.98-.833-2.75 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                Limpar Todos os Dados de Visitantes
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500 dark:text-gray-400">
                  Esta ação irá <strong class="text-red-600 dark:text-red-400">apagar permanentemente</strong> todos os registros de visitantes do sistema. 
                </p>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                  Total de registros: <span class="font-bold text-gray-900 dark:text-white">{{ safePagination.total }}</span>
                </p>
                <p class="text-sm text-red-600 dark:text-red-400 mt-2 font-medium">
                  ⚠️ Esta ação não pode ser desfeita!
                </p>
              </div>
              <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                  Digite "LIMPAR" para confirmar:
                </label>
                <input
                  v-model="confirmClearText"
                  type="text"
                  placeholder="Digite LIMPAR"
                  :class="[
                    'w-full rounded-xl border shadow-sm transition-colors duration-200',
                    confirmClearText === 'LIMPAR' 
                      ? 'border-green-500 bg-green-50 dark:bg-green-900/20 text-green-900 dark:text-green-100' 
                      : 'border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-gray-900 dark:text-white'
                  ]"
                />
              </div>
            </div>
          </div>
          <div class="mt-5 sm:mt-4 sm:flex sm:flex-row-reverse">
            <button
              @click="confirmClearAll"
              :disabled="confirmClearText !== 'LIMPAR'"
              :class="[
                'w-full inline-flex justify-center rounded-xl border border-transparent px-4 py-2 text-base font-medium text-white shadow-sm transition-all duration-200 sm:ml-3 sm:w-auto sm:text-sm',
                confirmClearText === 'LIMPAR' 
                  ? 'bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 transform hover:scale-105' 
                  : 'bg-gray-400 cursor-not-allowed opacity-50'
              ]"
            >
              <svg class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Limpar Todos os Dados
            </button>
            <button
              @click="showClearAllModal = false; confirmClearText = ''"
              class="mt-3 w-full inline-flex justify-center rounded-xl border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-4 py-2 text-base font-medium text-gray-700 dark:text-gray-300 shadow-sm hover:bg-gray-50 dark:hover:bg-gray-600 transition-colors duration-200 sm:mt-0 sm:w-auto sm:text-sm"
            >
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Notificação de Sucesso -->
    <div v-if="showSuccessNotification" class="fixed top-4 right-4 z-50 max-w-md">
      <div class="bg-green-500 text-white px-6 py-4 rounded-xl shadow-lg flex items-center transform transition-all duration-300 ease-in-out">
        <svg class="h-5 w-5 mr-3 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
        </svg>
        <span class="font-medium">{{ successMessage }}</span>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref, onMounted } from 'vue'
import { router, Link, usePage } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/Admin/StatsCard.vue'
import DeviceIcon from '@/Components/Admin/DeviceIcon.vue'

// Reactive variables
const showClearAllModal = ref(false)
const confirmClearText = ref('')
const showSuccessNotification = ref(false)
const successMessage = ref('')

const props = defineProps({
  visitors: Object,
  stats: Object,
  filters: Object
})

// Safe computed properties com proteção total contra undefined
const safeVisitors = computed(() => {
  try {
    if (!props?.visitors?.data) return []
    if (!Array.isArray(props.visitors.data)) return []
    return props.visitors.data
  } catch (error) {
    console.warn('Error accessing visitors data:', error)
    return []
  }
})

const safePagination = computed(() => {
  try {
    const defaultPagination = {
      current_page: 1,
      last_page: 1,
      per_page: 20,
      total: 0
    }
    
    if (!props?.visitors) return defaultPagination
    
    return {
      current_page: Number(props.visitors.current_page) || 1,
      last_page: Number(props.visitors.last_page) || 1,
      per_page: Number(props.visitors.per_page) || 20,
      total: Number(props.visitors.total) || 0
    }
  } catch (error) {
    console.warn('Error accessing pagination data:', error)
    return { current_page: 1, last_page: 1, per_page: 20, total: 0 }
  }
})

const safeStats = computed(() => {
  try {
    const defaultStats = {
      unique_today: 0,
      views_today: 0,
      views_week: 0,
      views_month: 0,
      unique_week: 0,
      unique_month: 0
    }
    
    if (!props?.stats || typeof props.stats !== 'object') return defaultStats
    
    return {
      unique_today: Number(props.stats.unique_today) || 0,
      views_today: Number(props.stats.views_today) || 0,
      views_week: Number(props.stats.views_week) || 0,
      views_month: Number(props.stats.views_month) || 0,
      unique_week: Number(props.stats.unique_week) || 0,
      unique_month: Number(props.stats.unique_month) || 0
    }
  } catch (error) {
    console.warn('Error accessing stats data:', error)
    return { unique_today: 0, views_today: 0, views_week: 0, views_month: 0, unique_week: 0, unique_month: 0 }
  }
})

const currentFilters = computed(() => {
  try {
    if (!props?.filters || typeof props.filters !== 'object') return {}
    return props.filters
  } catch (error) {
    console.warn('Error accessing filters data:', error)
    return {}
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
const updateFilters = (key, value) => {
  try {
    const newFilters = { ...currentFilters.value, [key]: value }
    router.get(route('admin.visitors'), newFilters, {
      preserveState: true,
      replace: true
    })
  } catch (error) {
    console.error('Error updating filters:', error)
  }
}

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

const exportData = () => {
  try {
    if (!safeVisitors.value || safeVisitors.value.length === 0) {
      alert('Nenhum dado para exportar')
      return
    }
    
    const csvContent = [
      ['IP', 'Cidade', 'País', 'Dispositivo', 'Navegador', 'Página', 'Data'].join(','),
      ...safeVisitors.value.map(visitor => [
        visitor.ip_address || '',
        visitor.city || '',
        visitor.country || '',
        visitor.device_type || '',
        visitor.browser || '',
        visitor.page_visited || '',
        visitor.visited_at ? formatDate(visitor.visited_at) : ''
      ].join(','))
    ].join('\n')

    const blob = new Blob([csvContent], { type: 'text/csv' })
    const url = window.URL.createObjectURL(blob)
    const a = document.createElement('a')
    a.href = url
    a.download = `visitantes_${new Date().toISOString().split('T')[0]}.csv`
    a.click()
    window.URL.revokeObjectURL(url)
  } catch (error) {
    console.error('Error exporting data:', error)
    alert('Erro ao exportar dados')
  }
}

const goToPage = (page) => {
  try {
    if (typeof page === 'number' && page >= 1 && page <= safePagination.value.last_page) {
      router.get(route('admin.visitors'), { ...currentFilters.value, page }, {
        preserveState: true,
        replace: true
      })
    }
  } catch (error) {
    console.error('Error navigating to page:', error)
  }
}

const confirmClearAll = () => {
  if (confirmClearText.value === "LIMPAR") {
    const totalVisitors = safePagination.value.total || 0
    router.delete('/api/admin/clear-all-visitors', {
      preserveState: true,
      preserveScroll: true,
      onSuccess: () => {
        showSuccessMessage(`Todos os ${totalVisitors} registros de visitantes foram removidos com sucesso!`)
        showClearAllModal.value = false
        confirmClearText.value = ''
      },
      onError: (errors) => {
        console.error('Erro ao limpar visitantes:', errors)
        alert('Erro ao limpar dados de visitantes. Tente novamente.')
      }
    })
  }
}

const showSuccessMessage = (message) => {
  successMessage.value = message
  showSuccessNotification.value = true
  setTimeout(() => {
    showSuccessNotification.value = false
  }, 4000)
}

// Check for flash messages on mount
onMounted(() => {
  const page = usePage()
  if (page.props.flash?.success) {
    showSuccessMessage(page.props.flash.success)
  }
})
</script>