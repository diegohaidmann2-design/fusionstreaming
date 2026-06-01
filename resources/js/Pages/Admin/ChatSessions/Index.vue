<template>
  <AdminLayout page-title="Chat Sessions" page-description="Gerenciar sessões de chat e qualificação de leads">
    <div class="space-y-6">
      <!-- Header com estatísticas -->
      <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <StatsCard
          title="Total de Sessões"
          :value="stats.total"
          icon="chat"
          :trend="0"
          color="blue"
        />
        <StatsCard
          title="Sessões Completas"
          :value="stats.completed"
          icon="check"
          :trend="0"
          color="green"
        />
        <StatsCard
          title="Sessões Pendentes"
          :value="stats.pending"
          icon="clock"
          :trend="0"
          color="yellow"
        />
      </div>

      <!-- Botão Apagar Todos -->
      <div v-if="stats.total > 0" class="flex justify-end">
        <button
          @click="showClearAllModal = true"
          class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md flex items-center space-x-2"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          <span>Limpar Todos ({{ stats.total }})</span>
        </button>
      </div>

      <!-- Filtros e busca -->
      <div class="bg-white dark:bg-slate-800 shadow-lg rounded-xl overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-slate-700">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <!-- Busca -->
            <div class="md:col-span-2">
              <input
                v-model="search"
                type="text"
                placeholder="Buscar por nome, telefone, cidade..."
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                @input="debouncedSearch"
              />
            </div>

            <!-- Filtro por status -->
            <div>
              <select
                v-model="filters.status"
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                @change="applyFilters"
              >
                <option value="">Todos os Status</option>
                <option value="active">Ativo</option>
                <option value="completed">Completo</option>
                <option value="abandoned">Abandonado</option>
              </select>
            </div>

            <!-- Filtro por conclusão -->
            <div>
              <select
                v-model="filters.completed"
                class="w-full px-4 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                @change="applyFilters"
              >
                <option value="">Todas</option>
                <option value="yes">Completas</option>
                <option value="no">Incompletas</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Ações em massa -->
        <div v-if="selectedSessions.length > 0" class="p-4 bg-red-50 dark:bg-red-900/20 border-b border-red-200 dark:border-red-800">
          <div class="flex items-center justify-between">
            <span class="text-sm text-red-800 dark:text-red-200">
              {{ selectedSessions.length }} sessão(ões) selecionada(s)
            </span>
            <button
              @click="showBulkDeleteModal = true"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200"
            >
              Excluir Selecionados
            </button>
          </div>
        </div>

        <!-- Tabela Desktop -->
        <div class="hidden md:block overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-slate-700">
            <thead class="bg-gray-50 dark:bg-slate-700">
              <tr>
                <th class="px-6 py-3 text-left">
                  <input
                    type="checkbox"
                    @change="toggleAll"
                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                  />
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Sessão
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Status
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Data/Hora
                </th>
                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 dark:text-slate-300 uppercase tracking-wider">
                  Ações
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-slate-800 divide-y divide-gray-200 dark:divide-slate-700">
              <tr
                v-for="session in chatSessions.data"
                :key="session.id"
                class="hover:bg-gray-50 dark:hover:bg-slate-700 transition-colors duration-200"
              >
                <td class="px-6 py-4">
                  <input
                    v-model="selectedSessions"
                    :value="session.id"
                    type="checkbox"
                    class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                  />
                </td>
                <td class="px-6 py-4">
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ session.session_id?.substring(0, 8) }}...
                  </div>
                  <div class="text-sm text-gray-500 dark:text-slate-400">
                    ID: {{ session.id }}
                  </div>
                  <div class="text-sm text-gray-500 dark:text-slate-400 mt-1">
                    {{ session.name || 'Não informado' }} • {{ session.whatsapp || 'Sem telefone' }}
                  </div>
                </td>
                <td class="px-6 py-4">
                  <span
                    class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                    :class="{
                      'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400': session.completed,
                      'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400': !session.completed && session.status === 'active',
                      'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400': session.status === 'abandoned'
                    }"
                  >
                    {{ session.completed ? 'Completa' : (session.status === 'active' ? 'Ativa' : 'Abandonada') }}
                  </span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-500 dark:text-slate-400">
                  {{ formatDate(session.created_at) }}
                </td>
                <td class="px-6 py-4 text-right text-sm font-medium">
                  <div class="flex justify-end space-x-2">
                    <Link
                      :href="`/admin/chat-sessions/${session.id}`"
                      class="inline-flex items-center px-3 py-1.5 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                    >
                      <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      Ver
                    </Link>
                    <button
                      @click="deleteSession(session)"
                      class="inline-flex items-center px-3 py-1.5 bg-red-600 hover:bg-red-700 text-white text-xs font-medium rounded-lg transition-colors duration-200 shadow-sm hover:shadow-md"
                    >
                      <svg class="w-3 h-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                      Excluir
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Layout Mobile -->
        <div class="md:hidden space-y-4">
          <div
            v-for="session in chatSessions.data"
            :key="session.id"
            class="bg-white dark:bg-slate-800 rounded-lg shadow-sm border border-gray-200 dark:border-slate-700 p-4"
          >
            <!-- Header do Card Mobile -->
            <div class="flex items-start justify-between mb-3">
              <div class="flex items-center space-x-2">
                <input
                  v-model="selectedSessions"
                  :value="session.id"
                  type="checkbox"
                  class="rounded border-gray-300 text-red-600 focus:ring-red-500"
                />
                <div>
                  <div class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ session.session_id?.substring(0, 8) }}...
                  </div>
                  <div class="text-xs text-gray-500 dark:text-slate-400">
                    ID: {{ session.id }}
                  </div>
                </div>
              </div>
              <span
                class="inline-flex px-2 py-1 text-xs font-semibold rounded-full"
                :class="{
                  'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400': session.completed,
                  'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400': !session.completed && session.status === 'active',
                  'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400': session.status === 'abandoned'
                }"
              >
                {{ session.completed ? 'Completa' : (session.status === 'active' ? 'Ativa' : 'Abandonada') }}
              </span>
            </div>

            <!-- Informações do Usuário -->
            <div class="space-y-2 mb-3">
              <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                </svg>
                <span class="text-sm text-gray-900 dark:text-white">{{ session.name || 'Não informado' }}</span>
              </div>
              <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="text-sm text-gray-500 dark:text-slate-400">{{ session.whatsapp || 'Sem telefone' }}</span>
              </div>
              <div class="flex items-center space-x-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm text-gray-500 dark:text-slate-400">{{ formatDate(session.created_at) }}</span>
              </div>
            </div>

            <!-- Ações Mobile -->
            <div class="flex space-x-2 pt-2 border-t border-gray-200 dark:border-slate-700">
              <Link
                :href="`/admin/chat-sessions/${session.id}`"
                class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200"
              >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Ver Detalhes
              </Link>
              <button
                @click="deleteSession(session)"
                class="flex-1 inline-flex items-center justify-center px-3 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-medium rounded-lg transition-colors duration-200"
              >
                <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Excluir
              </button>
            </div>
          </div>
        </div>

        <!-- Paginação -->
        <div v-if="chatSessions.data.length > 0" class="bg-white dark:bg-slate-800 px-6 py-3 border-t border-gray-200 dark:border-slate-700">
          <div class="flex items-center justify-between">
            <div class="text-sm text-gray-700 dark:text-slate-300">
              Mostrando {{ chatSessions.from }} até {{ chatSessions.to }} de {{ chatSessions.total }} resultados
            </div>
            <div class="flex space-x-2">
              <template v-for="link in chatSessions.links" :key="`link-${link.label}`">
                <Link
                  v-if="link.url"
                  :href="link.url"
                  :class="[
                    'px-3 py-1 text-sm rounded',
                    link.active
                      ? 'bg-red-600 text-white'
                      : 'text-gray-700 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700'
                  ]"
                  v-html="link.label"
                />
                <span
                  v-else
                  :class="[
                    'px-3 py-1 text-sm rounded',
                    link.active
                      ? 'bg-red-600 text-white'
                      : 'text-gray-400 dark:text-slate-500 cursor-not-allowed'
                  ]"
                  v-html="link.label"
                />
              </template>
            </div>
          </div>
        </div>

        <!-- Estado vazio -->
        <div v-if="chatSessions.data.length === 0" class="text-center py-12">
          <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
          </svg>
          <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Nenhuma sessão encontrada</h3>
          <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
            Nenhuma sessão de chat corresponde aos filtros aplicados.
          </p>
        </div>
      </div>

      <!-- Botão limpar todas -->
      <div v-if="stats.total > 0" class="flex justify-end">
        <button
          @click="showClearAllModal = true"
          class="px-6 py-3 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200 font-medium flex items-center space-x-2"
        >
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
          </svg>
          <span>Limpar Todos ({{ stats.total }})</span>
        </button>
      </div>
    </div>

    <!-- Modal de confirmação para exclusão individual -->
    <div v-if="sessionToDelete" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="sessionToDelete = null"></div>
        <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20 sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
              </div>
              <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                  Excluir Sessão de Chat
                </h3>
                <div class="mt-2">
                  <p class="text-sm text-gray-500 dark:text-slate-400">
                    Tem certeza que deseja excluir esta sessão de chat? Esta ação não pode ser desfeita.
                  </p>
                  <div class="mt-3 bg-gray-50 dark:bg-slate-700 rounded-lg p-3">
                    <p class="text-sm font-medium text-gray-900 dark:text-white">
                      Usuário: {{ sessionToDelete.name || 'Não informado' }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-slate-400">
                      Telefone: {{ sessionToDelete.whatsapp || 'Não informado' }}
                    </p>
                    <p class="text-sm text-gray-500 dark:text-slate-400">
                      Cidade: {{ sessionToDelete.city || 'Não informado' }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 dark:bg-slate-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
              @click="confirmDelete"
              type="button"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Excluir
            </button>
            <button
              @click="sessionToDelete = null"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de confirmação para limpar todos -->
    <div v-if="showClearAllModal" class="fixed inset-0 z-50 overflow-y-auto">
      <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showClearAllModal = false"></div>
        <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
          <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
            <div class="sm:flex sm:items-start">
              <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 dark:bg-red-900/20 sm:mx-0 sm:h-10 sm:w-10">
                <svg class="h-6 w-6 text-red-600 dark:text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
              </div>
              <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
                <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white">
                  Limpar Todas as Sessões
                </h3>
                <div class="mt-2">
                  <p class="text-sm text-gray-500 dark:text-slate-400">
                    Tem certeza que deseja excluir TODAS as {{ stats.total }} sessões de chat? Esta ação não pode ser desfeita.
                  </p>
                  <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Digite "LIMPAR" para confirmar:
                    </label>
                    <input
                      v-model="clearAllConfirmation"
                      type="text"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      :class="{
                        'border-green-500 bg-green-50 dark:bg-green-900/20': clearAllConfirmation === 'LIMPAR',
                        'border-red-500 bg-red-50 dark:bg-red-900/20': clearAllConfirmation && clearAllConfirmation !== 'LIMPAR'
                      }"
                      placeholder="Digite LIMPAR"
                    />
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="bg-gray-50 dark:bg-slate-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
            <button
              @click="confirmClearAll"
              type="button"
              :disabled="clearAllConfirmation !== 'LIMPAR'"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Limpar Todas
            </button>
            <button
              @click="showClearAllModal = false; clearAllConfirmation = ''"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Cancelar
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { ref, computed } from 'vue'
import { router, Link } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import StatsCard from '@/Components/StatsCard.vue'

const props = defineProps({
  chatSessions: Object,
  filters: Object,
  stats: Object
})

// Estado dos componentes
const selectedSessions = ref([])
const sessionToDelete = ref(null)
const showBulkDeleteModal = ref(false)
const showClearAllModal = ref(false)
const clearAllConfirmation = ref('')
const search = ref(props.filters.search || '')

// Estado dos filtros
const filters = ref({
  status: props.filters.status || '',
  completed: props.filters.completed || ''
})

// Debounce para busca
let searchTimeout
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    applyFilters()
  }, 500)
}

// Aplicar filtros
const applyFilters = () => {
  const params = new URLSearchParams()
  if (search.value) params.append('search', search.value)
  if (filters.value.status) params.append('status', filters.value.status)
  if (filters.value.completed) params.append('completed', filters.value.completed)
  
  const url = '/admin/chat-sessions' + (params.toString() ? '?' + params.toString() : '')
  
  router.get(url, {}, {
    preserveState: true,
    preserveScroll: true
  })
}

// Formatar data
const formatDate = (date) => {
  return new Date(date).toLocaleString('pt-BR')
}

// Selecionar/deselecionar todos
const toggleAll = (event) => {
  if (event.target.checked) {
    selectedSessions.value = props.chatSessions.data.map(session => session.id)
  } else {
    selectedSessions.value = []
  }
}

// Excluir sessão individual
const deleteSession = (session) => {
  sessionToDelete.value = session
}

const confirmDelete = () => {
  if (sessionToDelete.value) {
    const sessionName = sessionToDelete.value.name || 'usuário'
    router.delete(`/admin/chat-sessions/${sessionToDelete.value.id}`, {
      onSuccess: () => {
        showSuccessNotification(`Sessão de ${sessionName} removida com sucesso!`)
        sessionToDelete.value = null
      }
    })
  }
}

// Limpar todas as sessões
const confirmClearAll = () => {
  if (clearAllConfirmation.value === 'LIMPAR') {
    const totalSessions = props.stats.total
    router.delete('/admin/chat-sessions-clear-all', {
      onSuccess: () => {
        showClearAllModal.value = false
        clearAllConfirmation.value = ''
        showSuccessNotification(`Todas as ${totalSessions} sessões foram removidas com sucesso!`)
      },
      onError: (errors) => {
        console.error('Erro ao limpar sessões:', errors)
      }
    })
  }
}

// Mostrar notificação de sucesso
const showSuccessNotification = (message) => {
  // Criar elemento de notificação
  const notification = document.createElement('div')
  notification.className = 'fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg flex items-center space-x-2'
  notification.innerHTML = `
    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
    </svg>
    <span>${message}</span>
  `
  
  document.body.appendChild(notification)
  
  // Remover após 4 segundos
  setTimeout(() => {
    if (notification.parentNode) {
      notification.parentNode.removeChild(notification)
    }
  }, 4000)
}
</script>