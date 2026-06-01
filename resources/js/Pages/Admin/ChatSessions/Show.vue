<template>
  <AdminLayout page-title="Detalhes da Sessão" page-description="Visualizar histórico completo da conversa">
    <div class="space-y-6">
      <!-- Header com informações básicas -->
      <div class="bg-white dark:bg-slate-800 shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700">
          <div class="flex items-center justify-between">
            <div>
              <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                Sessão de Chat #{{ chatSession.id }}
              </h3>
              <p class="text-sm text-gray-500 dark:text-slate-400">
                {{ chatSession.session_id }}
              </p>
            </div>
            <div class="flex items-center space-x-3">
              <span
                class="inline-flex px-3 py-1 text-sm font-semibold rounded-full"
                :class="{
                  'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400': chatSession.completed,
                  'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400': !chatSession.completed && chatSession.status === 'active',
                  'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400': chatSession.status === 'abandoned'
                }"
              >
                {{ chatSession.completed ? 'Completa' : (chatSession.status === 'active' ? 'Ativa' : 'Abandonada') }}
              </span>
              <Link
                href="/admin/chat-sessions"
                class="px-4 py-2 bg-gray-600 text-white rounded-lg hover:bg-gray-700 transition-colors duration-200"
              >
                Voltar
              </Link>
            </div>
          </div>
        </div>

        <!-- Informações do usuário -->
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Nome</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ chatSession.name || 'Não informado' }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Telefone</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ chatSession.whatsapp || 'Não informado' }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Cidade</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ chatSession.city || 'Não informado' }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Data/Hora</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ formatDate(chatSession.created_at) }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Histórico Sky</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ getHistorySkyText(chatSession.conversation_log) }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Motivo do Contato</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ getContactReasonText(chatSession.conversation_log) }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Dispositivo</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ chatSession.device_info || 'Não identificado' }}
              </p>
            </div>
            <div>
              <h4 class="text-sm font-medium text-gray-500 dark:text-slate-400">Duração</h4>
              <p class="mt-1 text-sm font-semibold text-gray-900 dark:text-white">
                {{ calculateDuration() }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Histórico da conversa -->
      <div class="bg-white dark:bg-slate-800 shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700">
          <div class="flex items-center justify-between">
            <h3 class="text-lg font-medium text-gray-900 dark:text-white">
              Histórico da Conversa
            </h3>
            <!-- BOTÃO REMOVIDO - FUNCIONALIDADE DE EDIÇÃO DESATIVADA -->
            <!-- A edição do histórico viola a integridade dos dados -->
            <!-- Use a Base de Conhecimento para gerenciar perguntas/respostas -->
            <div class="text-sm text-gray-500 dark:text-slate-400">
              Visualização apenas - Histórico imutável
            </div>
          </div>
        </div>
        
        <div class="p-6">
          <div v-if="conversationSteps.length > 0" class="space-y-4">
            <div
              v-for="(step, index) in conversationSteps"
              :key="index"
              class="border-l-4 border-gray-200 dark:border-slate-600 pl-4 py-3"
              :class="{
                'border-blue-400': step.type === 'question',
                'border-green-400': step.type === 'answer',
                'border-red-400': step.type === 'validation'
              }"
            >
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                      <span
                        class="inline-flex px-2 py-1 text-xs font-semibold rounded"
                        :class="{
                          'bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400': step.type === 'question',
                          'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400': step.type === 'answer',
                          'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400': step.type === 'validation'
                        }"
                      >
                        {{ step.type === 'question' ? 'Pergunta' : step.type === 'answer' ? 'Resposta' : 'Validação' }}
                      </span>
                      <span class="text-xs text-gray-500 dark:text-slate-400">
                        Passo {{ index + 1 }}
                      </span>
                      <span v-if="step.edited_at" class="inline-flex px-1.5 py-0.5 text-xs font-medium bg-yellow-100 text-yellow-800 dark:bg-yellow-900/20 dark:text-yellow-400 rounded">
                        Editado
                      </span>
                      <span v-if="step.created_via_admin" class="inline-flex px-1.5 py-0.5 text-xs font-medium bg-purple-100 text-purple-800 dark:bg-purple-900/20 dark:text-purple-400 rounded">
                        Admin
                      </span>
                    </div>
                    <!-- BOTÕES REMOVIDOS - FUNCIONALIDADE DE EDIÇÃO DESATIVADA -->
                    <!-- VIOLAÇÃO DE INTEGRIDADE: Não é permitido editar histórico de conversas -->
                    <!-- Para gerenciar perguntas/respostas use: Admin > Base de Conhecimento -->
                    <div class="text-xs text-gray-400 dark:text-slate-500">
                      Dados históricos (somente leitura)
                    </div>
                  </div>
                  <p class="mt-2 text-sm text-gray-900 dark:text-white font-medium">
                    {{ step.question }}
                  </p>
                  <p v-if="step.answer" class="mt-1 text-sm text-gray-600 dark:text-slate-300">
                    <strong>Resposta:</strong> {{ step.answer }}
                  </p>
                  <p v-if="step.validation" class="mt-1 text-xs text-red-600 dark:text-red-400">
                    <strong>Validação:</strong> {{ step.validation }}
                  </p>
                </div>
                <div class="ml-4 text-xs text-gray-500 dark:text-slate-400">
                  {{ step.timestamp ? formatTime(step.timestamp) : 'Sem timestamp' }}
                </div>
              </div>
            </div>
          </div>
          
          <div v-else class="text-center py-8">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
            </svg>
            <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">Sem histórico de conversa</h3>
            <p class="mt-1 text-sm text-gray-500 dark:text-slate-400">
              Esta sessão não possui histórico de conversa registrado.
            </p>
          </div>
        </div>
      </div>

      <!-- Dados técnicos -->
      <div class="bg-white dark:bg-slate-800 shadow-lg rounded-xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-200 dark:border-slate-700">
          <h3 class="text-lg font-medium text-gray-900 dark:text-white">
            Dados Técnicos
          </h3>
        </div>
        
        <div class="p-6">
          <div class="bg-gray-50 dark:bg-slate-700 rounded-lg p-4">
            <pre class="text-xs text-gray-700 dark:text-slate-300 whitespace-pre-wrap">{{ JSON.stringify(chatSession, null, 2) }}</pre>
          </div>
        </div>
      </div>

      <!-- Modal de Edição de Mensagem -->
      <div v-if="showEditModal" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeEditModal"></div>
          <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                Editar Mensagem
              </h3>
              
              <form @submit.prevent="updateMessage">
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Step/Etapa
                    </label>
                    <select
                      v-model="editForm.step"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                    >
                      <option value="city">Cidade</option>
                      <option value="name">Nome</option>
                      <option value="whatsapp">WhatsApp</option>
                      <option value="iptv_experience">Experiência IPTV</option>
                      <option value="contact_reason">Motivo do Contato</option>
                    </select>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Pergunta
                    </label>
                    <textarea
                      v-model="editForm.question"
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                      maxlength="500"
                    ></textarea>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Resposta
                    </label>
                    <textarea
                      v-model="editForm.answer"
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                      maxlength="500"
                    ></textarea>
                  </div>
                </div>
                
                <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse">
                  <button
                    type="submit"
                    :disabled="isLoading"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                  >
                    {{ isLoading ? 'Salvando...' : 'Salvar' }}
                  </button>
                  <button
                    @click="closeEditModal"
                    type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                  >
                    Cancelar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>

      <!-- Modal de Adicionar Nova Mensagem -->
      <div v-if="showAddMessageModal" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
          <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="closeAddMessageModal"></div>
          <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
            <div class="bg-white dark:bg-slate-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
              <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">
                Adicionar Nova Mensagem
              </h3>
              
              <form @submit.prevent="addMessage">
                <div class="space-y-4">
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Step/Etapa
                    </label>
                    <select
                      v-model="addForm.step"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                    >
                      <option value="city">Cidade</option>
                      <option value="name">Nome</option>
                      <option value="whatsapp">WhatsApp</option>
                      <option value="iptv_experience">Experiência IPTV</option>
                      <option value="contact_reason">Motivo do Contato</option>
                    </select>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Pergunta
                    </label>
                    <textarea
                      v-model="addForm.question"
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                      maxlength="500"
                    ></textarea>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Resposta
                    </label>
                    <textarea
                      v-model="addForm.answer"
                      rows="3"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      required
                      maxlength="500"
                    ></textarea>
                  </div>
                  
                  <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                      Posição (opcional)
                    </label>
                    <input
                      v-model.number="addForm.position"
                      type="number"
                      min="0"
                      :max="conversationSteps.length"
                      class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-red-500 focus:border-red-500"
                      placeholder="Deixar vazio para adicionar no final"
                    />
                  </div>
                </div>
                
                <div class="mt-5 sm:mt-6 sm:flex sm:flex-row-reverse">
                  <button
                    type="submit"
                    :disabled="isLoading"
                    class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50"
                  >
                    {{ isLoading ? 'Adicionando...' : 'Adicionar' }}
                  </button>
                  <button
                    @click="closeAddMessageModal"
                    type="button"
                    class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
                  >
                    Cancelar
                  </button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { computed, ref, reactive } from 'vue'
import { Link, router } from '@inertiajs/vue3'
import axios from 'axios'
import AdminLayout from '@/Layouts/AdminLayout.vue'

const props = defineProps({
  chatSession: Object
})

// Reactive data for editing functionality
const showEditModal = ref(false)
const showAddMessageModal = ref(false)
const isLoading = ref(false)
const editingIndex = ref(null)

const editForm = reactive({
  step: '',
  question: '',
  answer: ''
})

const addForm = reactive({
  step: 'city',
  question: '',
  answer: '',
  position: null
})

// Mapear steps para perguntas corretas
const getQuestionFromStep = (step) => {
  const questions = {
    'city': '🗺️ Em qual cidade você está?',
    'name': '👤 Qual é o seu nome?',
    'whatsapp': '📱 Preciso do seu número de WhatsApp no formato: 27988887777',
    'had_sky': '🛰️ Você já teve ou tem Sky em casa anteriormente?',
    'contact_reason': '🎯 Qual o principal motivo do seu contato conosco hoje?',
    'iptv_experience': '📺 Você já teve experiência com IPTV anteriormente?'
  }
  return questions[step] || 'Pergunta não registrada'
}

// Processar histórico da conversa
const conversationSteps = computed(() => {
  if (!props.chatSession.conversation_log) return []
  
  try {
    const log = typeof props.chatSession.conversation_log === 'string' 
      ? JSON.parse(props.chatSession.conversation_log) 
      : props.chatSession.conversation_log
    
    return log.map((step, index) => ({
      ...step,
      type: step.type || 'question',
      question: step.question || getQuestionFromStep(step.step) || 'Pergunta não registrada',
      answer: step.answer || null,
      validation: step.validation || null,
      timestamp: step.timestamp || null,
      step: step.step,
      edited_at: step.edited_at,
      created_via_admin: step.created_via_admin
    }))
  } catch (error) {
    console.error('Erro ao processar conversation_log:', error)
    return []
  }
})

// Modal functions
const editMessage = (index, message) => {
  editingIndex.value = index
  editForm.step = message.step || 'city'
  editForm.question = message.question || ''
  editForm.answer = message.answer || ''
  showEditModal.value = true
}

const closeEditModal = () => {
  showEditModal.value = false
  editingIndex.value = null
  editForm.step = ''
  editForm.question = ''
  editForm.answer = ''
}

const closeAddMessageModal = () => {
  showAddMessageModal.value = false
  addForm.step = 'city'
  addForm.question = ''
  addForm.answer = ''
  addForm.position = null
}

// CRUD functions
const updateMessage = async () => {
  if (isLoading.value) return
  
  try {
    isLoading.value = true
    
    const response = await axios.put(
      `/admin/chat-sessions/${props.chatSession.id}/messages/${editingIndex.value}`,
      {
        step: editForm.step,
        question: editForm.question,
        answer: editForm.answer
      }
    )
    
    if (response.data.success) {
      router.reload()
      closeEditModal()
    }
  } catch (error) {
    console.error('Erro ao atualizar mensagem:', error)
    alert('Erro ao atualizar mensagem. Tente novamente.')
  } finally {
    isLoading.value = false
  }
}

const addMessage = async () => {
  if (isLoading.value) return
  
  try {
    isLoading.value = true
    
    const data = {
      step: addForm.step,
      question: addForm.question,
      answer: addForm.answer
    }
    
    if (addForm.position !== null) {
      data.position = addForm.position
    }
    
    const response = await axios.post(
      `/admin/chat-sessions/${props.chatSession.id}/messages`,
      data
    )
    
    if (response.data.success) {
      router.reload()
      closeAddMessageModal()
    }
  } catch (error) {
    console.error('Erro ao adicionar mensagem:', error)
    alert('Erro ao adicionar mensagem. Tente novamente.')
  } finally {
    isLoading.value = false
  }
}

const deleteMessage = async (index) => {
  if (!confirm('Tem certeza que deseja remover esta mensagem?')) return
  
  try {
    isLoading.value = true
    
    const response = await axios.delete(
      `/admin/chat-sessions/${props.chatSession.id}/messages/${index}`
    )
    
    if (response.data.success) {
      router.reload()
    }
  } catch (error) {
    console.error('Erro ao remover mensagem:', error)
    alert('Erro ao remover mensagem. Tente novamente.')
  } finally {
    isLoading.value = false
  }
}

// Obter texto do histórico Sky
const getHistorySkyText = (conversationLog) => {
  try {
    const log = typeof conversationLog === 'string' ? JSON.parse(conversationLog) : conversationLog
    const historyStep = log.find(step => step.step === 'had_sky')
    return historyStep?.answer || 'Não informado'
  } catch {
    return 'Não informado'
  }
}

// Obter texto do motivo do contato
const getContactReasonText = (conversationLog) => {
  try {
    const log = typeof conversationLog === 'string' ? JSON.parse(conversationLog) : conversationLog
    const reasonStep = log.find(step => step.step === 'contact_reason')
    return reasonStep?.answer || 'Não informado'
  } catch {
    return 'Não informado'
  }
}

// Calcular duração (aproximada baseada no número de steps)
const calculateDuration = () => {
  const steps = conversationSteps.value.length
  if (steps === 0) return 'Indeterminada'
  
  // Estima 30 segundos por step em média
  const estimatedMinutes = Math.ceil(steps * 0.5)
  return `~${estimatedMinutes} min`
}

// Formatar data completa
const formatDate = (date) => {
  return new Date(date).toLocaleString('pt-BR')
}

// Formatar apenas horário
const formatTime = (timestamp) => {
  if (!timestamp) return 'Sem timestamp'
  try {
    return new Date(timestamp).toLocaleTimeString('pt-BR')
  } catch (error) {
    return 'Timestamp inválido'
  }
}
</script>