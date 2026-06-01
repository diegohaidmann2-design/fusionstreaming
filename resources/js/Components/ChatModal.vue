<template>
    <div v-if="isOpen" class="fixed inset-0 z-[9999] overflow-y-auto" @click="$emit('close')">
        <!-- Overlay com blur -->
        <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm transition-opacity duration-300"></div>
        
        <!-- Modal Container -->
        <div class="flex items-center justify-center min-h-screen p-4">
            <div 
                class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-2xl w-full max-w-lg mx-auto transform transition-all duration-300 scale-100"
                @click.stop
            >
                <!-- Header do Modal -->
                <div class="bg-gradient-to-r from-red-600 to-red-700 p-4 text-white rounded-t-2xl relative">
                    <!-- Botão Fechar -->
                    <button 
                        @click="$emit('close')"
                        class="absolute top-3 right-3 text-white hover:text-gray-200 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                    
                    <div class="flex items-center">
                        <img 
                            src="/images/ponto-sky-logo.webp" 
                            alt="Fusion Streaming Logo" 
                            class="w-8 h-8 rounded-full bg-white p-1 mr-3"
                            @error="$event.target.style.display='none'"
                        />
                        <div class="w-3 h-3 bg-green-400 rounded-full mr-3 animate-pulse"></div>
                        <span class="font-medium">Fusion Streaming Online</span>
                    </div>
                </div>

                <!-- Chat Messages -->
                <div class="h-80 overflow-y-auto p-6 space-y-4 bg-gray-50" ref="chatContainer">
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
                                'max-w-xs px-4 py-3 rounded-2xl text-sm',
                                message.type === 'bot' 
                                    ? 'bg-white text-gray-900 shadow-md' 
                                    : 'bg-red-600 text-white'
                            ]"
                        >
                            <div v-html="message.content"></div>
                        </div>
                    </div>

                    <!-- Typing indicator -->
                    <div v-if="isTyping" class="flex justify-start">
                        <div class="bg-white px-4 py-3 rounded-2xl shadow-md">
                            <div class="flex space-x-1">
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.1s"></div>
                                <div class="w-2 h-2 bg-gray-400 rounded-full animate-bounce" style="animation-delay: 0.2s"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Chat Input -->
                <div class="border-t border-gray-300 p-4 bg-white rounded-b-2xl">
                    <!-- Text Input (sempre mostrar para name e whatsapp) -->
                    <div v-if="isTextInputStep()" class="space-y-2">
                        <div class="flex space-x-2">
                            <input
                                ref="textInputRef"
                                v-model="textInput"
                                @keypress.enter="submitTextAnswer"
                                @input="handleInputChange"
                                :placeholder="getInputPlaceholder()"
                                :maxlength="isWhatsAppStep() ? 11 : null"
                                class="flex-1 px-4 py-3 border border-gray-300 rounded-full focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white text-gray-900 transition-colors"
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
                        <div v-if="isWhatsAppStep() && textInput.length > 0" class="px-4">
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
                            class="w-full p-3 text-left bg-gray-50 border border-gray-300 rounded-lg hover:bg-red-50 hover:border-red-300 focus:outline-none focus:ring-2 focus:ring-red-500 transition-all disabled:opacity-50 disabled:cursor-not-allowed text-gray-900"
                        >
                            {{ option }}
                        </button>
                    </div>

                    <!-- Chat Ended State -->
                    <div v-else-if="chatEnded" class="text-center space-y-4">
                        <!-- Botão do WhatsApp (apenas para fluxo normal, não para redirecionamento) -->
                        <div v-if="showWhatsAppButton && whatsappUrl" class="animate-pulse">
                            <button
                                @click="openWhatsApp"
                                class="w-full bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white px-6 py-4 rounded-xl font-semibold text-lg shadow-lg transition-all duration-300 transform hover:scale-105 flex items-center justify-center space-x-3"
                            >
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="currentColor">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.488"/>
                                </svg>
                                <span>🚀 Abrir WhatsApp</span>
                            </button>
                            <p class="text-xs text-gray-500 mt-2">Clique no botão para contatar nosso especialista</p>
                        </div>
                        
                        <!-- Mensagem de redirecionamento (para "Outra cidade") -->
                        <div v-else-if="!whatsappUrl" class="text-center">
                            <div class="animate-pulse text-blue-600 text-sm">
                                🏠 Redirecionando para página inicial em breve...
                            </div>
                        </div>
                        
                        <!-- Botões de controle -->
                        <div class="flex space-x-2">
                            <button
                                @click="restartChat"
                                class="flex-1 px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors"
                            >
                                Reiniciar Chat
                            </button>
                            <button
                                @click="$emit('close')"
                                class="flex-1 px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors"
                            >
                                Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, nextTick, watch, computed } from 'vue'
import { router } from '@inertiajs/vue3'

// Props
const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    }
})

// Emits
const emit = defineEmits(['close'])

// Refs
const chatContainer = ref(null)
const textInputRef = ref(null)

// Estado do chat
const messages = ref([])
const currentStep = ref('user_type')
const currentOptions = ref([])
const isTyping = ref(false)
const chatEnded = ref(false)
const textInput = ref('')
const sessionId = ref(null)
const chatData = ref({})
const device = ref('desktop')
const whatsappUrl = ref('')
const showWhatsAppButton = ref(false)

// Helpers para identificar tipos de step
const isTextInputStep = () => {
    return isNameStep() || isWhatsAppStep()
}

const isNameStep = () => {
    return ['name', 'client_name', 'reseller_name'].includes(currentStep.value)
}

const isWhatsAppStep = () => {
    return ['whatsapp', 'client_whatsapp', 'reseller_whatsapp'].includes(currentStep.value)
}

// Estados computados
const canSubmit = computed(() => {
    if (isWhatsAppStep()) {
        return validateWhatsApp(textInput.value).valid
    }
    return textInput.value.trim().length > 0
})

// Watchers
watch(() => props.isOpen, (isOpen) => {
    if (isOpen) {
        initChat()
        nextTick(() => {
            if (textInputRef.value) {
                textInputRef.value.focus()
            }
        })
        // Prevent body scroll
        document.body.style.overflow = 'hidden'
    } else {
        // Restore body scroll
        document.body.style.overflow = ''
    }
}, { immediate: true })

// Métodos
const initChat = async () => {
    if (sessionId.value) {
        return // Já inicializado
    }
    
    try {
        // Verificar meta tag CSRF
        const csrfMetaTag = document.querySelector('meta[name="csrf-token"]');
        const csrfToken = csrfMetaTag?.getAttribute('content')
        
        const response = await fetch('/api/chat/start', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken })
            }
        })
        
        if (!response.ok) {
            const errorText = await response.text();
            throw new Error(`Erro HTTP ${response.status}: ${errorText}`)
        }

        const data = await response.json()
        
        // Definir dados do chat
        sessionId.value = data.session_id
        messages.value = [{ type: 'bot', content: data.message }]
        currentStep.value = data.step
        currentOptions.value = data.options || []
        
        detectDevice()
        scrollToBottom()
        
    } catch (error) {
        // Definir mensagem de erro
        messages.value = [{ type: 'bot', content: 'Desculpe, ocorreu um erro ao iniciar o chat. Tente novamente.' }];
    }
}

const selectOption = async (option) => {
    if (isTyping.value || chatEnded.value) return

    // Adicionar resposta do usuário
    messages.value.push({ type: 'user', content: option })
    
    await sendAnswer(option)
}

const submitTextAnswer = async () => {
    if (!canSubmit.value || isTyping.value || chatEnded.value) return

    const answer = textInput.value.trim()
    
    // Adicionar resposta do usuário  
    messages.value.push({ type: 'user', content: answer })
    
    // Limpar input
    textInput.value = ''
    
    await sendAnswer(answer)
}

const sendAnswer = async (answer) => {
    isTyping.value = true
    
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        const response = await fetch('/api/chat/answer', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                ...(csrfToken && { 'X-CSRF-TOKEN': csrfToken })
            },
            body: JSON.stringify({
                session_id: sessionId.value,
                answer: answer,
                step: currentStep.value,
                device: device.value
            })
        })

        if (!response.ok) {
            throw new Error('Erro ao enviar resposta')
        }

        const data = await response.json()
        
        setTimeout(() => {
            // Adicionar resposta do bot
            messages.value.push({ type: 'bot', content: data.message })
            
            // Atualizar estado
            currentStep.value = data.step
            currentOptions.value = data.options || []
            
            if (data.ended) {
                chatEnded.value = true
                
                // Se deve redirecionar para home (opção "Outra cidade")
                if (data.redirect_to_home) {
                    const delay = data.redirect_delay || 8000 // Default 8 segundos
                    setTimeout(() => {
                        window.location.href = '/'
                    }, delay)
                } else {
                    // Armazenar URL do WhatsApp (fluxo normal)
                    whatsappUrl.value = data.whatsapp_url
                    
                    // Mostrar botão para abrir WhatsApp (evita bloqueio de popup)
                    setTimeout(() => {
                        showWhatsAppButton.value = true
                    }, 1500)
                }
            }
            
            isTyping.value = false
            scrollToBottom()
        }, 1000)
        
    } catch (error) {
        setTimeout(() => {
            messages.value.push({ type: 'bot', content: 'Desculpe, ocorreu um erro. Tente novamente.' })
            isTyping.value = false
            scrollToBottom()
        }, 1000)
    }
}

const restartChat = () => {
    // Reset do estado
    messages.value = []
    currentStep.value = 'user_type'
    currentOptions.value = []
    chatEnded.value = false
    sessionId.value = null
    chatData.value = {}
    textInput.value = ''
    whatsappUrl.value = ''
    showWhatsAppButton.value = false
    
    // Reiniciar chat
    initChat()
}

const openWhatsApp = () => {
    if (!whatsappUrl.value) return
    
    // Tentar abrir em nova aba (funciona quando ação é disparada por clique do usuário)
    const newWindow = window.open(whatsappUrl.value, '_blank')
    
    // Fallback: se popup foi bloqueado, mostrar opção de copiar link
    if (!newWindow) {
        // Copiar link para clipboard
        navigator.clipboard.writeText(whatsappUrl.value).then(() => {
            alert('Link do WhatsApp copiado! Cole no seu navegador para continuar.')
        }).catch(() => {
            // Fallback para navegadores antigos
            prompt('Copie este link do WhatsApp:', whatsappUrl.value)
        })
    }
}

const scrollToBottom = () => {
    nextTick(() => {
        if (chatContainer.value) {
            chatContainer.value.scrollTop = chatContainer.value.scrollHeight
        }
    })
}

const detectDevice = () => {
    const userAgent = navigator.userAgent
    if (/tablet|ipad|playbook|silk/i.test(userAgent)) {
        device.value = 'tablet'
    } else if (/mobile|iphone|ipod|android|blackberry|opera|mini|windows\sce|palm|smartphone|iemobile/i.test(userAgent)) {
        device.value = 'mobile'
    } else {
        device.value = 'desktop'
    }
}

const getInputPlaceholder = () => {
    if (isNameStep()) {
        return 'Digite seu nome...'
    }
    if (isWhatsAppStep()) {
        return 'Digite seu WhatsApp (11987654321)...'
    }
    return 'Digite sua resposta...'
}

const handleInputChange = () => {
    if (isWhatsAppStep()) {
        // Permitir apenas números
        textInput.value = textInput.value.replace(/\D/g, '')
    }
}

const validateWhatsApp = (phone) => {
    if (!phone || phone.length === 0) {
        return { valid: false, message: 'Digite um número de WhatsApp' }
    }
    
    // Remove espaços e caracteres especiais
    const cleanPhone = phone.replace(/\D/g, '')
    
    // Verificar se tem entre 10 e 11 dígitos (com DDD)
    if (cleanPhone.length < 10 || cleanPhone.length > 11) {
        return { valid: false, message: 'Digite um número com DDD (ex: 11987654321)' }
    }
    
    // Verificar DDD válido (11-99)
    const ddd = cleanPhone.substring(0, 2)
    const dddNumber = parseInt(ddd)
    if (dddNumber < 11 || dddNumber > 99) {
        return { valid: false, message: 'DDD inválido. Use um DDD válido do Brasil' }
    }
    
    return { valid: true, message: 'Número válido' }
}

// Prevenir scroll da página quando modal estiver aberto
onMounted(() => {
    // Se modal já deveria estar aberto, inicializar chat
    if (props.isOpen) {
        setTimeout(() => {
            initChat();
        }, 100);
    }
    
    const handleEscape = (e) => {
        if (e.key === 'Escape' && props.isOpen) {
            emit('close')
        }
    }
    
    document.addEventListener('keydown', handleEscape)
    
    return () => {
        document.removeEventListener('keydown', handleEscape)
        document.body.style.overflow = ''
    }
})
</script>

<style scoped>
/* Animações personalizadas */
@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes slideUp {
    from { 
        opacity: 0; 
        transform: translateY(20px) scale(0.95); 
    }
    to { 
        opacity: 1; 
        transform: translateY(0) scale(1); 
    }
}

.animate-fade-in {
    animation: fadeIn 0.3s ease-out;
}

.animate-slide-up {
    animation: slideUp 0.3s ease-out;
}

/* Custom scrollbar */
.overflow-y-auto::-webkit-scrollbar {
    width: 6px;
}

.overflow-y-auto::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb {
    background: #c1c1c1;
    border-radius: 3px;
}

.overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #a8a8a8;
}

/* Dark mode scrollbar */
.dark .overflow-y-auto::-webkit-scrollbar-track {
    background: #374151;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb {
    background: #6b7280;
}

.dark .overflow-y-auto::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
}
</style>