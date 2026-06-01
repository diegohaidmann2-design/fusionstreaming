<template>
  <AdminLayout 
    page-title="Gestão de Leads" 
    page-description="Visualize e gerencie todos os leads capturados"
  >
    <!-- Success Notification -->
    <div 
      v-if="showSuccess"
      class="fixed top-4 right-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg transform transition-all duration-300 ease-in-out"
      :class="showSuccess ? 'translate-x-0 opacity-100' : 'translate-x-full opacity-0'"
    >
      <div class="flex items-center">
        <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
        </svg>
        {{ successMessage }}
      </div>
    </div>

    <!-- Filters -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6 p-6">
      <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Buscar
          </label>
          <TextInput
            v-model="filters.search"
            placeholder="Nome, email ou telefone..."
            @input="debouncedSearch"
          />
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Interesse
          </label>
          <select 
            v-model="filters.interest"
            @change="applyFilters"
            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-red-500 focus:ring-red-500"
          >
            <option value="">Todos os interesses</option>
            <option value="Quero alugar um ponto Sky">Quero alugar um ponto Sky</option>
            <option value="Contratação de serviços">Contratação de serviços</option>
            <option value="Dúvidas sobre planos">Dúvidas sobre planos</option>
            <option value="Informações sobre Sky">Informações sobre Sky</option>
            <option value="Suporte técnico">Suporte técnico</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Dispositivo
          </label>
          <select 
            v-model="filters.device_type"
            @change="applyFilters"
            class="w-full rounded-md border-gray-300 dark:border-gray-600 dark:bg-gray-700 shadow-sm focus:border-red-500 focus:ring-red-500"
          >
            <option value="">Todos os dispositivos</option>
            <option value="mobile">Mobile</option>
            <option value="desktop">Desktop</option>
            <option value="tablet">Tablet</option>
          </select>
        </div>
        
        <div class="lg:col-span-1">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Ações
          </label>
          
          <!-- Desktop: Botões alinhados com mesmo tamanho -->
          <div class="hidden lg:block space-y-2">
            <button
              @click="deleteAllLeads"
              v-if="leads?.data?.length > 0"
              class="w-full inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
            >
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Excluir Todos
            </button>
            
            <PrimaryButton @click="exportLeads" :disabled="loading" class="w-full justify-center text-xs px-3 py-2">
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Exportar CSV
            </PrimaryButton>
            
            <button
              @click="exportPdf" 
              :disabled="loading"
              class="w-full inline-flex items-center justify-center px-3 py-2 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
            >
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Exportar PDF
            </button>
            
            <SecondaryButton @click="clearFilters" class="w-full justify-center text-xs px-3 py-2">
              <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              Limpar Filtros
            </SecondaryButton>
          </div>
          
          <!-- Mobile/Tablet: Botões empilhados -->
          <div class="lg:hidden space-y-2">
            <button
              @click="deleteAllLeads"
              v-if="leads?.data?.length > 0"
              class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
              </svg>
              Excluir Todos os Leads
            </button>
            
            <PrimaryButton @click="exportLeads" :disabled="loading" class="w-full justify-center">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Exportar para CSV
            </PrimaryButton>
            
            <button
              @click="exportPdf" 
              :disabled="loading"
              class="w-full inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
              </svg>
              Exportar para PDF
            </button>
            
            <SecondaryButton @click="clearFilters" class="w-full justify-center">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
              </svg>
              Limpar Todos os Filtros
            </SecondaryButton>
          </div>
        </div>
      </div>
    </div>

    <!-- Loading State -->
    <div v-if="loading" class="text-center py-12">
      <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-red-600"></div>
      <p class="mt-2 text-gray-600 dark:text-gray-400">Carregando leads...</p>
    </div>

    <!-- Leads List -->
    <div v-else class="bg-white dark:bg-gray-800 shadow rounded-lg overflow-hidden">
      <div v-if="leads?.data?.length > 0">
        
        <!-- Desktop Table (hidden on mobile) -->
        <div class="hidden md:block overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Lead
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Contato
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Localização
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Interesse
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Dispositivo
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Data
                </th>
                <th class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Ações
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
              <tr v-for="lead in leads.data" :key="lead.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ lead.name }}
                  </div>
                  <div v-if="lead.email" class="text-sm text-gray-500 dark:text-gray-400">
                    {{ lead.email }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 dark:text-gray-100">
                    {{ lead.phone }}
                  </div>
                  <a 
                    :href="`https://wa.me/55${lead.phone.replace(/\D/g, '')}?text=Olá ${lead.name}! Vi que você demonstrou interesse nos nossos serviços da Ponto Sky.`"
                    target="_blank"
                    class="text-sm text-green-600 hover:text-green-500"
                  >
                    Conversar no WhatsApp
                  </a>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900 dark:text-gray-100">
                    {{ lead.city }}
                  </div>
                  <div v-if="lead.state" class="text-sm text-gray-500 dark:text-gray-400">
                    {{ lead.state }}
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                    {{ lead.interest }}
                  </span>
                </td>
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="flex items-center">
                    <DeviceIcon :device="lead.device_type" />
                    <span class="ml-2 text-sm text-gray-900 dark:text-gray-100 capitalize">
                      {{ lead.device_type || 'Não informado' }}
                    </span>
                  </div>
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ formatDate(lead.created_at) }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-center text-sm font-medium">
                  <div class="flex items-center justify-center space-x-2">
                    <!-- Botão Ver -->
                    <button
                      @click="viewLead(lead)"
                      class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
                      title="Ver detalhes do lead"
                    >
                      <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                      Ver
                    </button>
                    
                    <!-- Botão WhatsApp -->
                    <a
                      :href="`https://wa.me/5527988292633?text=Olá! Vi que você demonstrou interesse em nossos serviços de TV. Como posso ajudar ${lead.name}?`"
                      target="_blank"
                      class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200"
                      title="Contatar via WhatsApp"
                    >
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.588z"/>
                      </svg>
                      WhatsApp
                    </a>
                    
                    <!-- Botão Excluir -->
                    <button
                      @click="deleteLead(lead)"
                      class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
                      title="Excluir lead"
                    >
                      <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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

        <!-- Mobile Cards (visible only on mobile) -->
        <div class="md:hidden divide-y divide-gray-200 dark:divide-gray-700">
          <div v-for="lead in leads.data" :key="'mobile-' + lead.id" class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700">
            <!-- Header do Card -->
            <div class="flex items-center justify-between mb-3">
              <div class="flex items-center space-x-2">
                <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                  {{ lead.name }}
                </h3>
                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                  {{ lead.interest }}
                </span>
              </div>
              <div class="flex items-center">
                <DeviceIcon :device="lead.device_type" />
              </div>
            </div>

            <!-- Informações do Lead -->
            <div class="space-y-2 mb-4">
              <!-- Telefone -->
              <div class="flex items-center text-sm">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                </svg>
                <span class="text-gray-900 dark:text-gray-100">{{ lead.phone }}</span>
              </div>

              <!-- Email (se existir) -->
              <div v-if="lead.email" class="flex items-center text-sm">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 3.26a2 2 0 001.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
                <span class="text-gray-600 dark:text-gray-400">{{ lead.email }}</span>
              </div>

              <!-- Localização -->
              <div class="flex items-center text-sm">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                </svg>
                <span class="text-gray-900 dark:text-gray-100">{{ lead.city }}</span>
                <span v-if="lead.state" class="text-gray-500 dark:text-gray-400 ml-1">- {{ lead.state }}</span>
              </div>

              <!-- Data -->
              <div class="flex items-center text-sm">
                <svg class="w-4 h-4 mr-2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <span class="text-gray-600 dark:text-gray-400">{{ formatDate(lead.created_at) }}</span>
              </div>
            </div>

            <!-- Ações do Card -->
            <div class="flex space-x-2">
              <button
                @click="viewLead(lead)"
                class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200"
              >
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                </svg>
                Ver
              </button>
              
              <a
                :href="`https://wa.me/5527988292633?text=Olá! Vi que você demonstrou interesse em nossos serviços de TV. Como posso ajudar ${lead.name}?`"
                target="_blank"
                class="flex-1 inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors duration-200"
              >
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.890-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.588z"/>
                </svg>
                WhatsApp
              </a>
              
              <button
                @click="deleteLead(lead)"
                class="inline-flex items-center justify-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition-colors duration-200"
              >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Empty State -->
      <div v-else class="text-center py-12">
        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
        </svg>
        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-gray-100">Nenhum lead encontrado</h3>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
          {{ Object.values(filters).some(v => v) ? 'Tente ajustar os filtros' : 'Leads aparecerão aqui quando forem capturados' }}
        </p>
      </div>

      <!-- Pagination -->
      <div v-if="leads?.data?.length > 0" class="bg-white dark:bg-gray-800 px-4 py-3 border-t border-gray-200 dark:border-gray-700 sm:px-6">
        <div class="flex items-center justify-between">
          <div class="flex items-center">
            <p class="text-sm text-gray-700 dark:text-gray-300">
              Mostrando
              <span class="font-medium">{{ leads.from }}</span>
              a
              <span class="font-medium">{{ leads.to }}</span>
              de
              <span class="font-medium">{{ leads.total }}</span>
              resultados
            </p>
          </div>
          
          <div class="flex items-center space-x-2">
            <button
              @click="changePage(leads.current_page - 1)"
              :disabled="!leads.prev_page_url"
              class="relative inline-flex items-center px-2 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm font-medium text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Anterior
            </button>
            
            <span class="text-sm text-gray-700 dark:text-gray-300">
              Página {{ leads.current_page }} de {{ leads.last_page }}
            </span>
            
            <button
              @click="changePage(leads.current_page + 1)"
              :disabled="!leads.next_page_url"
              class="relative inline-flex items-center px-2 py-2 border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm font-medium text-gray-500 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed"
            >
              Próxima
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Lead Detail Modal -->
    <Modal :show="showModal" @close="showModal = false">
      <div class="p-6" v-if="selectedLead">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">
          Detalhes do Lead
        </h3>
        
        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nome</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.name }}</p>
          </div>
          
          <div v-if="selectedLead.email">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Email</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.email }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Telefone</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.phone }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Cidade</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.city }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Interesse</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.interest }}</p>
          </div>
          
          <div v-if="selectedLead.message">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Mensagem</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ selectedLead.message }}</p>
          </div>
          
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Data de Cadastro</label>
            <p class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(selectedLead.created_at) }}</p>
          </div>
        </div>
        
        <div class="mt-6 flex justify-end space-x-3">
          <SecondaryButton @click="showModal = false">
            Fechar
          </SecondaryButton>
          <PrimaryButton
            @click="contactLead(selectedLead)"
            class="bg-green-600 hover:bg-green-700"
          >
            Contatar via WhatsApp
          </PrimaryButton>
        </div>
      </div>
    </Modal>

    <!-- Delete Confirmation Modal -->
    <Modal :show="showDeleteModal" @close="cancelDelete" max-width="md">
      <div class="p-6" v-if="selectedLead">
        <div class="flex items-center justify-center w-12 h-12 mx-auto bg-red-100 dark:bg-red-900/20 rounded-full mb-4">
          <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
          </svg>
        </div>
        
        <div class="text-center">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
            Confirmar Exclusão
          </h3>
          <p class="text-sm text-gray-600 dark:text-gray-300 mb-6">
            Você está prestes a excluir permanentemente o lead:
          </p>
        </div>
        
        <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
          <div class="grid grid-cols-2 gap-4 text-sm">
            <div>
              <span class="font-medium text-gray-700 dark:text-gray-300">Nome:</span>
              <p class="text-gray-900 dark:text-white">{{ selectedLead.name }}</p>
            </div>
            <div>
              <span class="font-medium text-gray-700 dark:text-gray-300">Telefone:</span>
              <p class="text-gray-900 dark:text-white">{{ selectedLead.phone || 'N/A' }}</p>
            </div>
            <div>
              <span class="font-medium text-gray-700 dark:text-gray-300">Email:</span>
              <p class="text-gray-900 dark:text-white">{{ selectedLead.email || 'N/A' }}</p>
            </div>
            <div>
              <span class="font-medium text-gray-700 dark:text-gray-300">Cidade:</span>
              <p class="text-gray-900 dark:text-white">{{ selectedLead.city || 'N/A' }}</p>
            </div>
          </div>
        </div>
        
        <div class="bg-red-50 dark:bg-red-900/10 border border-red-200 dark:border-red-800 rounded-lg p-3 mb-6">
          <div class="flex">
            <svg class="w-5 h-5 text-red-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <p class="text-sm text-red-700 dark:text-red-300">
              <strong>Atenção:</strong> Esta ação não pode ser desfeita.
            </p>
          </div>
        </div>
        
        <div class="flex justify-end space-x-3">
          <SecondaryButton @click="cancelDelete">
            Cancelar
          </SecondaryButton>
          <button
            @click="confirmDelete"
            class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Confirmar Exclusão
          </button>
        </div>
      </div>
    </Modal>

    <!-- Bulk Delete Confirmation Modal -->
    <Modal :show="showBulkDeleteModal" @close="cancelBulkDelete" max-width="lg">
      <div class="p-6">
        <div class="flex items-center justify-center w-16 h-16 mx-auto bg-red-100 dark:bg-red-900/20 rounded-full mb-6">
          <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
          </svg>
        </div>
        
        <div class="text-center mb-6">
          <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
            ⚠️ EXCLUSÃO EM MASSA
          </h3>
          <p class="text-gray-600 dark:text-gray-300">
            Você está prestes a excluir <strong class="text-red-600 dark:text-red-400">TODOS os {{ leads?.total || 0 }} leads</strong> permanentemente.
          </p>
        </div>
        
        <div class="bg-red-50 dark:bg-red-900/10 border-2 border-red-200 dark:border-red-800 rounded-lg p-6 mb-6">
          <div class="flex items-start">
            <svg class="w-6 h-6 text-red-500 mr-3 mt-1" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
            </svg>
            <div>
              <h4 class="font-semibold text-red-800 dark:text-red-300 mb-2">ATENÇÃO: Operação Irreversível</h4>
              <ul class="text-sm text-red-700 dark:text-red-400 space-y-1">
                <li>• Todos os dados dos leads serão perdidos permanentemente</li>
                <li>• Esta ação NÃO pode ser desfeita</li>
                <li>• Recomendamos fazer backup antes de prosseguir</li>
              </ul>
            </div>
          </div>
        </div>
        
        <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 mb-6">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Para confirmar, digite <strong class="text-red-600 dark:text-red-400">"CONFIRMAR"</strong> na caixa abaixo:
          </label>
          <TextInput
            v-model="confirmText"
            placeholder="Digite CONFIRMAR para prosseguir..."
            class="w-full"
            :class="confirmText === 'CONFIRMAR' ? 'border-green-500 ring-green-500' : 'border-red-300 ring-red-300'"
          />
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
            Deve ser exatamente "CONFIRMAR" (em maiúsculas)
          </p>
        </div>
        
        <div class="flex justify-end space-x-3">
          <SecondaryButton @click="cancelBulkDelete">
            Cancelar
          </SecondaryButton>
          <button
            @click="confirmBulkDelete"
            :disabled="confirmText !== 'CONFIRMAR'"
            class="inline-flex items-center px-6 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 focus:bg-red-700 active:bg-red-900 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2 transition ease-in-out duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
            </svg>
            Excluir Todos os Leads
          </button>
        </div>
      </div>
    </Modal>
  </AdminLayout>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import TextInput from '@/Components/TextInput.vue'
import PrimaryButton from '@/Components/PrimaryButton.vue'
import SecondaryButton from '@/Components/SecondaryButton.vue'
import Modal from '@/Components/Modal.vue'
import DeviceIcon from '@/Components/Admin/DeviceIcon.vue'

const loading = ref(true)
const leads = ref(null)
const showModal = ref(false)
const selectedLead = ref(null)
const successMessage = ref('')
const showSuccess = ref(false)
const showDeleteModal = ref(false)
const showBulkDeleteModal = ref(false)
const confirmText = ref('')

// Filters
const filters = ref({
  search: '',
  interest: '',
  device_type: '',
  date_from: '',
  date_to: ''
})

// Debounced search
let searchTimeout = null
const debouncedSearch = () => {
  clearTimeout(searchTimeout)
  searchTimeout = setTimeout(() => {
    applyFilters()
  }, 500)
}

const fetchLeads = async (page = 1) => {
  loading.value = true
  try {
    const params = new URLSearchParams({
      page: page.toString(),
      per_page: '15',
      ...Object.fromEntries(
        Object.entries(filters.value).filter(([key, value]) => value !== '')
      )
    })
    
    const response = await fetch(`/api/admin/leads?${params}`, {
      headers: {
        'Authorization': `Bearer ${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')}`,
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    })
    
    if (response.ok) {
      leads.value = await response.json()
    }
  } catch (error) {
    console.error('Erro ao carregar leads:', error)
  } finally {
    loading.value = false
  }
}

const applyFilters = () => {
  fetchLeads(1)
}

const clearFilters = () => {
  filters.value = {
    search: '',
    interest: '',
    device_type: '',
    date_from: '',
    date_to: ''
  }
  fetchLeads(1)
}

const changePage = (page) => {
  if (page >= 1 && page <= leads.value.last_page) {
    fetchLeads(page)
  }
}

const viewLead = (lead) => {
  selectedLead.value = lead
  showModal.value = true
}

const deleteLead = async (lead) => {
  selectedLead.value = lead
  showDeleteModal.value = true
}

const confirmDelete = async () => {
  if (selectedLead.value) {
    router.delete(`/api/admin/leads/${selectedLead.value.id}`, {
      preserveState: true,
      preserveScroll: true,
      onSuccess: () => {
        showSuccessMessage(`Lead de ${selectedLead.value.name} removido com sucesso!`)
        fetchLeads(leads.value.current_page)
        showDeleteModal.value = false
        selectedLead.value = null
      },
      onError: (errors) => {
        console.error('Erro ao excluir lead:', errors)
        showSuccessMessage('Erro ao excluir lead. Tente novamente.', 'error')
      }
    })
  }
}

const cancelDelete = () => {
  showDeleteModal.value = false
  selectedLead.value = null
}

const deleteAllLeads = async () => {
  showBulkDeleteModal.value = true
}

const confirmBulkDelete = async () => {
  if (confirmText.value === "CONFIRMAR") {
    const totalLeads = leads.value?.total || 0
    router.delete('/api/admin/bulk-destroy-leads', {
      preserveState: true,
      preserveScroll: true,
      onSuccess: () => {
        showSuccessMessage(`Todos os ${totalLeads} leads foram removidos com sucesso!`)
        fetchLeads(1)
        showBulkDeleteModal.value = false
        confirmText.value = ''
      },
      onError: (errors) => {
        console.error('Erro ao excluir todos os leads:', errors)
        showSuccessMessage('Erro ao excluir leads. Tente novamente.', 'error')
      }
    })
  }
}

const cancelBulkDelete = () => {
  showBulkDeleteModal.value = false
  confirmText.value = ''
}

const exportLeads = async () => {
  try {
    const params = new URLSearchParams(
      Object.fromEntries(
        Object.entries(filters.value).filter(([key, value]) => value !== '')
      )
    )
    
    const response = await fetch(`/api/admin/leads/export?${params}`, {
      headers: {
        'Authorization': `Bearer ${document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')}`
      }
    })
    
    if (response.ok) {
      const blob = await response.blob()
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = `leads_${new Date().toISOString().split('T')[0]}.csv`
      document.body.appendChild(a)
      a.click()
      window.URL.revokeObjectURL(url)
      document.body.removeChild(a)
    }
  } catch (error) {
    console.error('Erro ao exportar leads:', error)
  }
}

const contactLead = (lead) => {
  const phone = lead.phone.replace(/\D/g, '')
  const message = `Olá ${lead.name}! Vi que você demonstrou interesse nos nossos serviços da Ponto Sky. Como posso ajudá-lo?`
  const whatsappUrl = `https://wa.me/55${phone}?text=${encodeURIComponent(message)}`
  window.open(whatsappUrl, '_blank')
  showModal.value = false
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

// Show success message function
const showSuccessMessage = (message, type = 'success') => {
  successMessage.value = message
  showSuccess.value = true
  setTimeout(() => {
    showSuccess.value = false
  }, 4000) // Hide after 4 seconds
}

// Função para exportar PDF
const exportPdf = async () => {
  try {
    const params = new URLSearchParams(
      Object.fromEntries(
        Object.entries(filters.value).filter(([key, value]) => value !== '')
      )
    )
    
    const response = await fetch(`/admin/leads/export-pdf?${params}`, {
      method: 'GET',
      headers: {
        'Accept': 'application/pdf',
        'X-Requested-With': 'XMLHttpRequest',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
      },
      credentials: 'include'
    })
    
    if (response.ok) {
      const blob = await response.blob()
      const url = window.URL.createObjectURL(blob)
      const a = document.createElement('a')
      a.href = url
      a.download = `RELATORIO_LEADS_PONTO_SKY_${new Date().toISOString().split('T')[0]}.pdf`
      document.body.appendChild(a)
      a.click()
      window.URL.revokeObjectURL(url)
      document.body.removeChild(a)
    } else {
      throw new Error(`Erro HTTP: ${response.status}`)
    }
  } catch (error) {
    console.error('Erro ao exportar PDF:', error)
    alert('Erro ao exportar PDF. Tente novamente.')
  }
}

onMounted(() => {
  fetchLeads()
})
</script>