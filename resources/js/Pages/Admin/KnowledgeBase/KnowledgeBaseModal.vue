<template>
  <div class="fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="$emit('close')"></div>
      <div class="inline-block align-bottom bg-white dark:bg-slate-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
        <form @submit.prevent="submit">
          <div class="bg-white dark:bg-slate-800 px-6 pt-6 pb-4">
            <div class="flex items-center justify-between mb-6">
              <h3 class="text-lg font-medium text-gray-900 dark:text-white">
                {{ item ? 'Editar Pergunta' : 'Nova Pergunta' }}
              </h3>
              <button
                type="button"
                @click="$emit('close')"
                class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
              >
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
              </button>
            </div>
            
            <div class="space-y-6">
              <!-- Step Identifier -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Step Identifier *
                </label>
                <select
                  v-model="form.step_identifier"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  required
                >
                  <option value="">Selecione um step</option>
                  <option value="city">city - Cidade/Região</option>
                  <option value="name">name - Nome do usuário</option>
                  <option value="whatsapp">whatsapp - Telefone WhatsApp</option>
                  <option value="iptv_experience">iptv_experience - Experiência com IPTV</option>
                  <option value="contact_reason">contact_reason - Motivo do contato</option>
                </select>
              </div>

              <!-- Question Pattern -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Padrão da Pergunta *
                </label>
                <textarea
                  v-model="form.question_pattern"
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  placeholder="Ex: Em qual região do Brasil você está?"
                  required
                  maxlength="500"
                ></textarea>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Esta será a pergunta exibida para o usuário
                </p>
              </div>

              <!-- Answer Text -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Texto da Resposta/Mensagem *
                </label>
                <textarea
                  v-model="form.answer_text"
                  rows="4"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  placeholder="Ex: 🗺️ Em qual região do Brasil você está?"
                  required
                ></textarea>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Texto que o chatbot enviará. Pode incluir HTML e emojis.
                </p>
              </div>

              <!-- Category -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Categoria
                </label>
                <input
                  v-model="form.category"
                  type="text"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  placeholder="Ex: Localização, Contato, Experiência"
                  maxlength="100"
                />
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Opcional. Para organizar as perguntas por grupos.
                </p>
              </div>

              <!-- Options (for multiple choice) -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Opções (Multiple Choice)
                </label>
                <div class="space-y-2">
                  <div v-for="(option, index) in form.options" :key="index" class="flex space-x-2">
                    <input
                      v-model="form.options[index]"
                      type="text"
                      class="flex-1 px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                      placeholder="Opção de resposta"
                    />
                    <button
                      type="button"
                      @click="removeOption(index)"
                      class="px-3 py-2 text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                    >
                      <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                      </svg>
                    </button>
                  </div>
                  <button
                    type="button"
                    @click="addOption"
                    class="w-full px-3 py-2 border-2 border-dashed border-gray-300 dark:border-slate-600 text-gray-500 dark:text-slate-400 rounded-lg hover:border-green-400 hover:text-green-600 dark:hover:border-green-500 dark:hover:text-green-400 transition-colors"
                  >
                    + Adicionar Opção
                  </button>
                </div>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Para perguntas de múltipla escolha. Deixe vazio para input de texto livre.
                </p>
              </div>

              <!-- Display Order -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Ordem de Exibição
                </label>
                <input
                  v-model.number="form.display_order"
                  type="number"
                  min="0"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  placeholder="0"
                />
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Ordem numérica para organizar a sequência das perguntas.
                </p>
              </div>

              <!-- Metadata (Advanced) -->
              <div>
                <label class="block text-sm font-medium text-gray-700 dark:text-slate-300 mb-2">
                  Configurações Avançadas (JSON)
                </label>
                <textarea
                  v-model="metadataText"
                  rows="3"
                  class="w-full px-3 py-2 border border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white rounded-lg focus:ring-2 focus:ring-green-500 focus:border-green-500"
                  placeholder='{"next_step": "name", "input_type": "multiple_choice"}'
                ></textarea>
                <p class="text-xs text-gray-500 dark:text-slate-400 mt-1">
                  Opcional. Configurações avançadas em formato JSON (next_step, input_type, validation, etc.)
                </p>
              </div>
            </div>
          </div>
          
          <div class="bg-gray-50 dark:bg-slate-700 px-6 py-4 sm:flex sm:flex-row-reverse">
            <button
              type="submit"
              :disabled="isLoading"
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm disabled:opacity-50 disabled:cursor-not-allowed"
            >
              {{ isLoading ? 'Salvando...' : (item ? 'Atualizar' : 'Criar') }}
            </button>
            <button
              @click="$emit('close')"
              type="button"
              class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 dark:border-slate-600 shadow-sm px-4 py-2 bg-white dark:bg-slate-800 text-base font-medium text-gray-700 dark:text-slate-300 hover:bg-gray-50 dark:hover:bg-slate-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm"
            >
              Cancelar
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref, watch, computed } from 'vue'
import { router } from '@inertiajs/vue3'
import axios from 'axios'

const props = defineProps({
  item: Object,
  categories: Array,
  steps: Array
})

const emit = defineEmits(['close', 'saved'])

const isLoading = ref(false)

const form = reactive({
  step_identifier: '',
  question_pattern: '',
  answer_text: '',
  category: '',
  options: [],
  display_order: 0,
  metadata: {}
})

const metadataText = ref('')

// Initialize form
if (props.item) {
  Object.assign(form, {
    step_identifier: props.item.step_identifier || '',
    question_pattern: props.item.question_pattern || '',
    answer_text: props.item.answer_text || '',
    category: props.item.category || '',
    options: props.item.options || [],
    display_order: props.item.display_order || 0,
    metadata: props.item.metadata || {}
  })
  metadataText.value = JSON.stringify(props.item.metadata || {}, null, 2)
}

// Watch metadata text changes
watch(metadataText, (newValue) => {
  try {
    form.metadata = newValue ? JSON.parse(newValue) : {}
  } catch (e) {
    // Invalid JSON, keep previous value
  }
})

const addOption = () => {
  form.options.push('')
}

const removeOption = (index) => {
  form.options.splice(index, 1)
}

const submit = async () => {
  if (isLoading.value) return
  
  try {
    isLoading.value = true
    
    // Parse metadata if it's a string
    let metadata = form.metadata
    if (typeof metadataText.value === 'string' && metadataText.value.trim()) {
      try {
        metadata = JSON.parse(metadataText.value)
      } catch (e) {
        alert('Erro no JSON das configurações avançadas. Verifique a sintaxe.')
        return
      }
    }
    
    const data = {
      ...form,
      metadata,
      options: form.options.filter(option => option.trim() !== '')
    }
    
    if (props.item) {
      // Update
      await axios.put(`/admin/knowledge-base/${props.item.id}`, data)
    } else {
      // Create
      await router.post('/admin/knowledge-base', data)
    }
    
    emit('saved')
  } catch (error) {
    console.error('Erro ao salvar:', error)
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat()
      alert('Erro de validação:\n' + errors.join('\n'))
    } else {
      alert('Erro ao salvar. Tente novamente.')
    }
  } finally {
    isLoading.value = false
  }
}
</script>