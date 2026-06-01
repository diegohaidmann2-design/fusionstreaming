<template>
  <AdminLayout>
    <Head title="Configurações de E-mail" />
    
    <div class="space-y-6">
      <!-- Header -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">
          <div class="flex items-center justify-between">
            <div>
              <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Configurações de E-mail</h2>
              <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Configure o SMTP para envio automático de e-mails do sistema
              </p>
            </div>
            <div class="flex items-center space-x-2">
              <div :class="[
                'px-3 py-1 rounded-full text-sm font-medium',
                setting ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
              ]">
                {{ setting ? 'Configurado' : 'Não Configurado' }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Formulário de Configuração -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
          <form @submit.prevent="submitForm" class="space-y-6">
            <!-- Configurações básicas SMTP -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="smtp_host" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Host SMTP *
                </label>
                <input
                  id="smtp_host"
                  v-model="form.smtp_host"
                  type="text"
                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                  placeholder="smtp.gmail.com"
                  required
                />
                <p class="mt-1 text-xs text-gray-500">Ex: smtp.gmail.com, smtp.hostinger.com</p>
              </div>

              <div>
                <label for="smtp_port" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Porta SMTP *
                </label>
                <input
                  id="smtp_port"
                  v-model="form.smtp_port"
                  type="number"
                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                  placeholder="587"
                  min="1"
                  max="65535"
                  required
                />
                <p class="mt-1 text-xs text-gray-500">Ex: 587 (TLS), 465 (SSL), 25</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="smtp_username" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Usuário SMTP *
                </label>
                <input
                  id="smtp_username"
                  v-model="form.smtp_username"
                  type="text"
                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                  placeholder="seu-email@gmail.com"
                  required
                />
              </div>

              <div>
                <label for="smtp_password" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Senha SMTP *
                </label>
                <div class="relative">
                  <input
                    id="smtp_password"
                    v-model="form.smtp_password"
                    :type="showPassword ? 'text' : 'password'"
                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm pr-10"
                    placeholder="Senha do e-mail ou senha de app"
                    required
                  />
                  <button
                    type="button"
                    @click="showPassword = !showPassword"
                    class="absolute inset-y-0 right-0 pr-3 flex items-center"
                  >
                    <svg v-if="!showPassword" class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <svg v-else class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L8.464 8.464a5.978 5.978 0 00-5.982 5.982m4.242 4.242L8.464 15.536m7.07.707a10.97 10.97 0 01-7.071 0m0 0L6.343 18.364M8.464 15.536a5.978 5.978 0 01-5.982-5.982" />
                    </svg>
                  </button>
                </div>
                <p class="mt-1 text-xs text-gray-500">Para Gmail, use senha de aplicativo</p>
              </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
              <div>
                <label for="smtp_encryption" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  Criptografia *
                </label>
                <select
                  id="smtp_encryption"
                  v-model="form.smtp_encryption"
                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                  required
                >
                  <option value="">Selecione...</option>
                  <option value="tls">TLS (Recomendado)</option>
                  <option value="ssl">SSL</option>
                </select>
              </div>

              <div class="flex items-center">
                <div class="flex items-center h-5">
                  <input
                    id="use_gmail"
                    v-model="form.use_gmail"
                    type="checkbox"
                    class="focus:ring-red-500 h-4 w-4 text-red-600 border-gray-300 dark:border-gray-700 rounded"
                  />
                </div>
                <div class="ml-3 text-sm">
                  <label for="use_gmail" class="font-medium text-gray-700 dark:text-gray-300">
                    Usar configurações específicas do Gmail
                  </label>
                  <p class="text-gray-500">Aplicar configurações otimizadas para Gmail</p>
                </div>
              </div>
            </div>

            <!-- Configurações do remetente -->
            <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
              <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Informações do Remetente</h3>
              
              <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                  <label for="from_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    E-mail Remetente *
                  </label>
                  <input
                    id="from_email"
                    v-model="form.from_email"
                    type="email"
                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                    placeholder="noreply@pontosky.com"
                    required
                  />
                </div>

                <div>
                  <label for="from_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nome do Remetente *
                  </label>
                  <input
                    id="from_name"
                    v-model="form.from_name"
                    type="text"
                    class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                    placeholder="Ponto Sky"
                    required
                  />
                </div>
              </div>
              
              <div>
                <label for="admin_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                  E-mail do Administrador *
                </label>
                <input
                  id="admin_email"
                  v-model="form.admin_email"
                  type="email"
                  class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                  placeholder="admin@pontosky.com"
                  required
                />
                <p class="mt-1 text-sm text-gray-500">E-mail que receberá as notificações de novos leads</p>
              </div>
            </div>

            <!-- Botões de ação -->
            <div class="flex items-center justify-between pt-6 border-t border-gray-200 dark:border-gray-700">
              <div class="flex space-x-3">
                <button
                  type="submit"
                  :disabled="processing"
                  class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
                >
                  <svg v-if="processing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0l3 3-3 3v6a8 8 0 01-8-8z"></path>
                  </svg>
                  {{ setting ? 'Atualizar Configurações' : 'Salvar Configurações' }}
                </button>
                
                <button
                  type="button"
                  @click="showTestModal = true"
                  :disabled="!setting"
                  class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 disabled:opacity-50"
                >
                  Testar E-mail
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Guia de configuração -->
      <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg p-6">
        <h3 class="text-lg font-medium text-blue-900 dark:text-blue-100 mb-4">📚 Guia de Configuração</h3>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
          <div>
            <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">Gmail:</h4>
            <ul class="space-y-1 text-blue-800 dark:text-blue-200">
              <li>Host: smtp.gmail.com</li>
              <li>Porta: 587 (TLS)</li>
              <li>Use senha de aplicativo, não sua senha normal</li>
            </ul>
          </div>
          
          <div>
            <h4 class="font-semibold text-blue-900 dark:text-blue-100 mb-2">Hostinger:</h4>
            <ul class="space-y-1 text-blue-800 dark:text-blue-200">
              <li>Host: smtp.hostinger.com</li>
              <li>Porta: 587 (TLS) ou 465 (SSL)</li>
              <li>Use sua senha de e-mail normal</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Modal de Teste de E-mail -->
    <div v-if="showTestModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
        <div class="mt-3">
          <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Testar Configurações de E-mail</h3>
          
          <form @submit.prevent="sendTestEmail">
            <div class="mb-4">
              <label for="test_email" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                E-mail de Destino
              </label>
              <input
                id="test_email"
                v-model="testForm.test_email"
                type="email"
                class="mt-1 block w-full rounded-md border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-red-500 focus:ring-red-500 sm:text-sm"
                placeholder="teste@exemplo.com"
                required
              />
            </div>
            
            <div class="flex items-center justify-end space-x-3">
              <button
                type="button"
                @click="showTestModal = false"
                class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700"
              >
                Cancelar
              </button>
              <button
                type="submit"
                :disabled="testProcessing"
                class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-red-600 hover:bg-red-700 disabled:opacity-50"
              >
                <svg v-if="testProcessing" class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                  <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                  <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0l3 3-3 3v6a8 8 0 01-8-8z"></path>
                </svg>
                Enviar Teste
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Modal de Resultado do Teste -->
    <div v-if="showTestResultModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
      <div class="relative top-20 mx-auto p-6 border max-w-lg shadow-lg rounded-lg bg-white dark:bg-gray-800">
        <div class="mt-3">
          <!-- Header do modal -->
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium" :class="testResult?.type === 'success' ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'">
              {{ testResult?.title }}
            </h3>
            <button @click="closeTestResult" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-200">
              <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>
          
          <!-- Conteúdo do resultado -->
          <div class="space-y-4">
            <!-- Mensagem principal -->
            <div class="p-4 rounded-lg" :class="testResult?.type === 'success' ? 'bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800'">
              <p class="text-sm" :class="testResult?.type === 'success' ? 'text-green-800 dark:text-green-200' : 'text-red-800 dark:text-red-200'">
                {{ testResult?.message }}
              </p>
            </div>
            
            <!-- Resultados dos testes -->
            <div v-if="testResult?.tests && Object.keys(testResult.tests).length" class="space-y-3">
              <h4 class="font-medium text-gray-900 dark:text-white">🔍 Resultados dos Testes:</h4>
              <div class="space-y-2">
                <div v-for="(test, testName) in testResult.tests" :key="testName" 
                     class="flex items-start space-x-3 p-3 rounded-lg border"
                     :class="test.status === 'success' ? 'bg-green-50 dark:bg-green-900/20 border-green-200 dark:border-green-800' : 'bg-red-50 dark:bg-red-900/20 border-red-200 dark:border-red-800'">
                  <span class="flex-shrink-0 w-2 h-2 rounded-full mt-1.5"
                        :class="test.status === 'success' ? 'bg-green-500' : 'bg-red-500'"></span>
                  <div class="flex-1">
                    <p class="text-sm font-medium capitalize" 
                       :class="test.status === 'success' ? 'text-green-800 dark:text-green-200' : 'text-red-800 dark:text-red-200'">
                      {{ testName.replace('_', ' ') }}
                    </p>
                    <p class="text-xs mt-1" 
                       :class="test.status === 'success' ? 'text-green-700 dark:text-green-300' : 'text-red-700 dark:text-red-300'">
                      {{ test.message }}
                    </p>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- Recomendações -->
            <div v-if="testResult?.recommendations?.length" class="space-y-2">
              <h4 class="font-medium text-blue-600 dark:text-blue-400">💡 Informações e Recomendações:</h4>
              <div class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-md p-3">
                <ul class="text-sm text-blue-800 dark:text-blue-200 space-y-1">
                  <li v-for="recommendation in testResult.recommendations" :key="recommendation" class="flex items-start">
                    <span class="text-blue-500 mr-2 flex-shrink-0">•</span>
                    <span>{{ recommendation }}</span>
                  </li>
                </ul>
              </div>
            </div>
          </div>
          
          <!-- Botão de fechar -->
          <div class="flex justify-end mt-6">
            <button
              @click="closeTestResult"
              class="inline-flex items-center px-4 py-2 border border-gray-300 dark:border-gray-600 text-sm font-medium rounded-md text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500"
            >
              Fechar
            </button>
          </div>
        </div>
      </div>
    </div>
  </AdminLayout>
</template>

<script setup>
import { Head, useForm, router } from '@inertiajs/vue3'
import { ref, onMounted } from 'vue'
import AdminLayout from '@/Layouts/AdminLayout.vue'
import axios from 'axios'

const props = defineProps({
  setting: Object
})

const showPassword = ref(false)
const showTestModal = ref(false)
const processing = ref(false)
const testProcessing = ref(false)

// Formulário principal
const form = useForm({
  smtp_host: '',
  smtp_port: 587,
  smtp_username: '',
  smtp_password: '',
  smtp_encryption: 'tls',
  from_email: '',
  from_name: 'Ponto Sky',
  admin_email: '',
  use_gmail: false
})

// Formulário de teste
const testForm = useForm({
  test_email: ''
})

// Preencher formulário se já existem configurações
onMounted(() => {
  if (props.setting) {
    form.smtp_host = props.setting.smtp_host || ''
    form.smtp_port = props.setting.smtp_port || 587
    form.smtp_username = props.setting.smtp_username || ''
    form.smtp_password = '' // Sempre vazio por segurança
    form.smtp_encryption = props.setting.smtp_encryption || 'tls'
    form.from_email = props.setting.from_email || ''
    form.from_name = props.setting.from_name || 'Ponto Sky'
    form.admin_email = props.setting.admin_email || ''
    form.use_gmail = props.setting.use_gmail || false
  }
})

const submitForm = () => {
  processing.value = true
  
  if (props.setting) {
    form.put(route('admin.email-settings.update', props.setting.id), {
      onFinish: () => processing.value = false
    })
  } else {
    form.post(route('admin.email-settings.store'), {
      onFinish: () => processing.value = false
    })
  }
}

const sendTestEmail = async () => {
  testProcessing.value = true
  
  try {
    const response = await axios.post(route('admin.email-settings.test'), {
      test_email: testForm.test_email
    })
    
    if (response.data.success) {
      // Sucesso - mostrar detalhes do envio
      showTestResult({
        type: 'success',
        title: '✅ E-mail enviado com sucesso!',
        message: 'Teste de e-mail realizado com sucesso',
        tests: response.data.tests,
        recommendations: response.data.recommendations
      })
    } else {
      // Erro retornado pelo servidor
      showTestResult({
        type: 'error',
        title: '❌ Erro no teste de e-mail',
        message: response.data.error || 'Erro desconhecido',
        tests: response.data.tests || {},
        recommendations: response.data.recommendations || []
      })
    }
    
    showTestModal.value = false
    testForm.reset()
    
  } catch (error) {
    let errorData = null
    
    if (error.response && error.response.data) {
      errorData = error.response.data
    }
    
    // Mostrar erro detalhado
    showTestResult({
      type: 'error',
      title: '❌ Erro no teste de e-mail',
      message: errorData?.error || 'Erro desconhecido ao enviar e-mail',
      details: errorData?.details || error.message,
      suggestions: errorData?.suggestions || []
    })
    
    showTestModal.value = false
  } finally {
    testProcessing.value = false
  }
}

// Sistema de exibição de resultados do teste
const testResult = ref(null)
const showTestResultModal = ref(false)

const showTestResult = (result) => {
  testResult.value = result
  showTestResultModal.value = true
}

const closeTestResult = () => {
  showTestResultModal.value = false
  testResult.value = null
}
</script>