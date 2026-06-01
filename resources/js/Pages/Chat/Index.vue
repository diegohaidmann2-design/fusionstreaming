<template>
    <div class="min-h-screen bg-gradient-to-br from-red-50 to-gray-100 dark:from-gray-900 dark:to-gray-800">
        <Head title="Atendimento Fusion Streaming" />
        
        <!-- Header -->
        <div class="bg-white dark:bg-gray-800 shadow-lg">
            <div class="max-w-4xl mx-auto px-4 py-6">
                <div class="flex items-center justify-center">
                    <img 
                        src="/images/ponto-sky-logo.webp" 
                        alt="Fusion Streaming" 
                        class="h-12 w-auto"
                    />
                    <div class="ml-4">
                        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                            Atendimento Fusion Streaming
                        </h1>
                        <p class="text-sm text-gray-600 dark:text-gray-400">
                            Assistente virtual de streaming
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chat Container -->
        <div class="max-w-2xl mx-auto p-4">
            <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl overflow-hidden">
                <!-- Chat Header -->
                <div class="bg-gradient-to-r from-red-600 to-red-700 p-4 text-white">
                    <div class="flex items-center">
                        <img 
                            src="/images/ponto-sky-logo.webp" 
                            alt="Fusion Streaming Logo" 
                            class="w-8 h-8 rounded-full bg-white p-1 mr-3"
                            @error="$event.target.style.display='none'"
                        />
                        <div class="w-3 h-3 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                        <span class="font-medium">Atendente Virtual Online</span>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="h-96 overflow-y-auto p-6 space-y-4" ref="chatContainer">
                    <!-- Messages -->
                    <div 
                        v-for="(message, index) in messages" 
                        :key="index"
                        :class="[
                            'flex',
                            message.type === 'bot' ? 'justify-start' : 'justify-end'
                        ]"
                    >
                        <div 
                            :class="[
                                'max-w-xs lg:max-w-md px-4 py-3 rounded-2xl text-sm',
                                message.type === 'bot' 
                                    ? 'bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-white' 
                                    : 'bg-red-600 text-white'
                            ]"
                        >
                            <div v-html="message.content"></div>
                        </div>
                    </div>

                    <!-- Typing indicator -->
                    <div v-if="isTyping" class="flex justify-start">
                        <div class="bg-gray-100 dark:bg-gray-700 px-4 py-3 rounded-2xl">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="border-t dark:border-gray-700 p-4">
                    <!-- Text Input (sempre mostrar para name e whatsapp) -->
                    <div v-if="currentStep === 'name' || currentStep === 'whatsapp'" class="space-y-2">
                        <div class="flex space-x-2">
                            <input
                                ref="textInputRef"
                                v-model="textInput"
                                @keypress.enter="submitTextAnswer"
                                @input="handleInputChange"
                                :placeholder="getInputPlaceholder()"
                                :maxlength="currentStep === 'whatsapp' ? 11 : null"
                                class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-full focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent dark:bg-gray-700 dark:text-white transition-colors"
                                :disabled="isTyping || chatEnded"
                            />
                            <button
                                @click="submitTextAnswer"
                                :disabled="!canSubmit || isTyping || chatEnded"
                                class="px-6 py-3 bg-red-600 text-white rounded-full hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500 disabled:opacity-50 disabled:cursor-not-allowed transition-colors"
                            >
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                </svg>
                            </button>
                        </div>
                        <!-- Validação visual em tempo real para WhatsApp -->
                        <div v-if="currentStep === 'whatsapp' && textInput.length > 0" class="px-4">
                            <div v-if="!validateWhatsApp(textInput).valid" class="text-red-500 text-xs">
                                {{ validateWhatsApp(textInput).message }}
                            </div>
                            <div v-else class="text-green-500 text-xs">
                                ✓ Número válido
                            </div>
                        </div>
                    </div>

                    <!-- Multiple Choice Options (apenas quando não é input de texto) -->
                    <div v-else-if="currentOptions.length > 0" class="space-y-2">
                        <button
                            v-for="option in currentOptions"
                            :key="option"
                            @click="selectOption(option)"
                            :disabled="isTyping || chatEnded"
                            class="w-full p-3 text-left bg-white dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg hover:bg-red-50 dark:hover:bg-gray-600 hover:border-red-300 dark:hover:border-red-500 focus:outline-none focus:ring-2 focus:ring-red-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        >
                            {{ option }}
                        </button>
                    </div>


                    <!-- End Chat State -->
                    <div v-else-if="chatEnded" class="text-center">
                        <p class="text-gray-500 dark:text-gray-400 text-sm">
                            Chat finalizado
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { Head } from '@inertiajs/vue3'
import { ref, computed, onMounted, nextTick } from 'vue'
import axios from 'axios'

// Reactive variables
const messages = ref([])
const currentStep = ref('start')
const currentOptions = ref([])
const textInput = ref('')
const isTyping = ref(false)
const chatEnded = ref(false)
const sessionId = ref('')
const chatContainer = ref(null)
const textInputRef = ref(null)

// Computed para controlar o botão de envio
const canSubmit = computed(() => {
    if (!textInput.value.trim()) return false
    
    // Para WhatsApp, só permitir se for válido
    if (currentStep.value === 'whatsapp') {
        return validateWhatsAppBR(textInput.value).valid
    }
    
    return true
})

// Chat flow configuration
const chatFlow = {
    start: {
        message: `🎬 Olá! Bem-vindo à Fusion Streaming! Vamos encontrar o plano perfeito para você!<br><br>
                 Atendemos todo o Brasil com os melhores planos de streaming IPTV.<br><br>
                 <strong>Em qual região você está?</strong>`,
        options: ['Região Norte', 'Região Nordeste', 'Região Centro-Oeste', 'Região Sudeste', 'Região Sul'],
        next: 'city'
    },
    city: {
        message: '✨ Excelente! Agora me diga seu nome para personalizar seu atendimento:',
        type: 'text',
        next: 'name'
    },
    name: {
        message: '📱 Prazer em conhecê-lo, {name}! Preciso do seu WhatsApp para enviar informações:',
        type: 'text',
        next: 'whatsapp'
    },
    whatsapp: {
        message: '📺 Perfeito! Você já utilizou serviços de streaming/IPTV antes?',
        options: ['Sim, já utilizei', 'Não, seria minha primeira vez', 'Utilizo atualmente outro serviço'],
        next: 'iptv_experience'
    },
    iptv_experience: {
        message: '🎯 Qual é o seu principal interesse na Fusion Streaming?',
        options: ['Filmes e Séries', 'Esportes ao vivo', 'Canais Premium (PPV)', 'Plano completo', 'Informações sobre preços'],
        next: 'contact_reason'
    }
}

// Initialize chat
onMounted(() => {
    startChat()
})

// Start chat session
async function startChat() {
    try {
        const response = await axios.post('/api/chat/start')
        sessionId.value = response.data.session_id
        
        // Show welcome message
        await addBotMessage(chatFlow.start.message)
        currentOptions.value = chatFlow.start.options
        currentStep.value = chatFlow.start.next
    } catch (error) {
        console.error('Erro ao iniciar chat:', error)
        await addBotMessage('Ops! Ocorreu um erro ao iniciar o chat. Tente novamente.')
    }
}

// Add bot message with typing animation
async function addBotMessage(content, delay = 1000) {
    isTyping.value = true
    await new Promise(resolve => setTimeout(resolve, delay))
    
    messages.value.push({
        type: 'bot',
        content: content,
        timestamp: new Date()
    })
    
    isTyping.value = false
    await scrollToBottom()
}

// Add user message
function addUserMessage(content) {
    messages.value.push({
        type: 'user',
        content: content,
        timestamp: new Date()
    })
    scrollToBottom()
}

// Select multiple choice option
async function selectOption(option) {
    // Prevenir múltiplos cliques
    if (isTyping.value || chatEnded.value) return
    
    addUserMessage(option)
    currentOptions.value = [] // Limpar opções imediatamente
    
    try {
        const currentStepKey = getCurrentStepKey()
        const question = getQuestionFromStep(currentStepKey)
        
        
        const response = await axios.post('/api/chat/answer', {
            session_id: sessionId.value,
            step: currentStepKey,
            answer: option,
            question: question
        })


        if (response.data.ended && response.data.redirect_to_home) {
            await addBotMessage(response.data.message)
            chatEnded.value = true
            // Redirecionar para home após 8 segundos
            const delay = response.data.redirect_delay || 8000
            setTimeout(() => {
                window.location.href = '/'
            }, delay)
            return
        }

        if (response.data.error) {
            await addBotMessage(response.data.message)
            // Para erros de validação, manter o step atual e limpar opções para mostrar input
            currentOptions.value = []
            // Não avançar o step quando há erro
            return
        }

        if (response.data.completed) {
            await addBotMessage(response.data.message)
            chatEnded.value = true
            setTimeout(() => {
                window.open(response.data.whatsapp_url, '_blank')
            }, 2000)
            return
        }

        await processNextStep()
    } catch (error) {
        console.error('Erro ao processar resposta:', error)
        await addBotMessage('Ops! Ocorreu um erro. Tente novamente.')
        currentOptions.value = [] // Restaurar opções em caso de erro
    }
}

// Validação frontend para WhatsApp BR
function validateWhatsAppBR(value) {
    // Remover espaços e caracteres especiais
    const cleanValue = value.replace(/[^0-9]/g, '')
    
    // Verificar se tem entre 10 e 11 dígitos (com DDD)
    if (cleanValue.length < 10 || cleanValue.length > 11) {
        return {
            valid: false,
            message: 'Digite um número com DDD (ex: 11987654321)'
        }
    }
    
    // Verificar DDD válido (11-99)
    const ddd = cleanValue.substring(0, 2)
    const dddNumber = parseInt(ddd)
    if (dddNumber < 11 || dddNumber > 99) {
        return {
            valid: false,
            message: 'DDD inválido. Use um DDD válido do Brasil'
        }
    }
    
    return { valid: true }
}

// Manter função antiga para compatibilidade
function validateWhatsApp(value) {
    return validateWhatsAppBR(value)
}

// Submit text answer
async function submitTextAnswer() {
    if (!textInput.value.trim()) return

    const answer = textInput.value.trim()
    
    // VALIDAÇÃO FRONTEND para WhatsApp
    if (currentStep.value === 'whatsapp') {
        const validation = validateWhatsAppBR(answer)
        if (!validation.valid) {
            // Mostrar erro sem enviar ao servidor
            await addBotMessage(validation.message)
            // Campo permanece visível automaticamente pois currentStep não muda
            return
        }
    }
    
    addUserMessage(answer)
    
    try {
        const currentStepKey = getCurrentStepKey()
        const question = getQuestionFromStep(currentStepKey)
        
        const response = await axios.post('/api/chat/answer', {
            session_id: sessionId.value,
            step: currentStepKey,
            answer: answer,
            question: question
        })

        textInput.value = ''

        // Com validação frontend, não deve mais ter erros de validação do servidor
        if (response.data.error) {
            await addBotMessage(response.data.message)
            return  
        }

        if (response.data.completed) {
            await addBotMessage(response.data.message)
            chatEnded.value = true
            setTimeout(() => {
                window.open(response.data.whatsapp_url, '_blank')
            }, 2000)
            return
        }

        await processNextStep()
    } catch (error) {
        console.error('Erro ao processar resposta:', error)
        await addBotMessage('Ops! Ocorreu um erro. Tente novamente.')
    }
}

// Process next step in chat flow
async function processNextStep() {
    const stepKeys = Object.keys(chatFlow)
    const currentIndex = stepKeys.findIndex(key => chatFlow[key].next === currentStep.value)
    
    if (currentIndex === -1) return

    const currentStepConfig = chatFlow[stepKeys[currentIndex]]
    const nextStepConfig = chatFlow[currentStep.value]
    
    if (nextStepConfig) {
        let message = nextStepConfig.message
        
        // Replace placeholders with user data
        if (message.includes('{name}')) {
            const userMessages = messages.value.filter(m => m.type === 'user')
            // Pegar o nome (segunda resposta do usuário, após cidade)
            if (userMessages.length >= 2) {
                message = message.replace('{name}', userMessages[1].content)
            }
        }
        
        await addBotMessage(message)
        
        if (nextStepConfig.options) {
            currentOptions.value = nextStepConfig.options
        } else {
            currentOptions.value = []
        }
        
        currentStep.value = nextStepConfig.next
    }
}

// Helper functions
function getCurrentStepKey() {
    // Retornar o step atual sem mapeamento confuso
    // O currentStep já representa o step correto que está sendo processado
    return currentStep.value
}

function getQuestionFromStep(stepKey) {
    // Para o step contact_reason, a pergunta já foi enviada anteriormente
    // Retornar uma string padrão para evitar null
    return chatFlow[stepKey]?.message || 'Resposta do usuário'
}

function getInputPlaceholder() {
    if (currentStep.value === 'name') {
        return 'Digite seu nome...'
    } else if (currentStep.value === 'whatsapp') {
        return 'Digite seu WhatsApp (ex: 11987654321)...'
    }
    return 'Digite sua resposta...'
}

// Handle input formatting for WhatsApp com validação visual
function handleInputChange(event) {
    if (currentStep.value === 'whatsapp') {
        // Remove caracteres não numéricos
        let value = event.target.value.replace(/[^0-9]/g, '')
        
        // Limitar a 11 dígitos (DDD + 9)
        if (value.length > 11) {
            value = value.slice(0, 11)
        }
        
        textInput.value = value
        
        // Validação visual em tempo real
        const input = event.target
        if (value.length > 0) {
            const validation = validateWhatsAppBR(value)
            if (!validation.valid) {
                input.classList.add('border-red-500', 'focus:ring-red-500')
                input.classList.remove('border-gray-300', 'focus:ring-red-500', 'focus:border-transparent')
            } else {
                input.classList.remove('border-red-500', 'focus:ring-red-500')
                input.classList.add('border-green-500', 'focus:ring-green-500')
            }
        } else {
            input.classList.remove('border-red-500', 'border-green-500', 'focus:ring-red-500', 'focus:ring-green-500')
            input.classList.add('border-gray-300', 'focus:ring-red-500')
        }
    }
}

async function scrollToBottom() {
    await nextTick()
    if (chatContainer.value) {
        chatContainer.value.scrollTop = chatContainer.value.scrollHeight
    }
}
</script>

<style scoped>
/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 4px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: transparent;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #cbd5e0;
    border-radius: 4px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #a0aec0;
}
</style>