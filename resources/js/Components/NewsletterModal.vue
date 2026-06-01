<template>
    <Teleport to="body">
        <div v-if="isOpen" class="fixed inset-0 z-50 overflow-y-auto">
            <!-- Overlay -->
            <div 
                class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm transition-opacity"
                @click="closeModal"
            ></div>
            
            <!-- Modal -->
            <div class="flex min-h-full items-center justify-center p-4">
                <div 
                    class="relative w-full max-w-md transform rounded-2xl bg-white dark:bg-gray-800 p-6 shadow-2xl transition-all"
                    @click.stop
                >
                    <!-- Close Button -->
                    <button 
                        @click="closeModal"
                        class="absolute right-4 top-4 text-gray-400 hover:text-gray-600 dark:hover:text-gray-300 transition-colors"
                    >
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                    
                    <!-- Success State -->
                    <div v-if="isSuccess" class="text-center">
                        <div class="mx-auto w-16 h-16 mb-4 bg-green-100 dark:bg-green-900 rounded-full flex items-center justify-center">
                            <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2">
                            Sucesso!
                        </h3>
                        <p class="text-gray-600 dark:text-gray-300 mb-6">
                            {{ successMessage }}
                        </p>
                        <button 
                            @click="closeModal"
                            class="w-full px-4 py-2 bg-gradient-to-r from-green-600 to-green-700 text-white font-medium rounded-lg hover:from-green-700 hover:to-green-800 transition-all duration-200"
                        >
                            Fechar
                        </button>
                    </div>
                    
                    <!-- Form State -->
                    <div v-else>
                        <!-- Header -->
                        <div class="text-center mb-6">
                            <div class="mx-auto w-16 h-16 mb-4 bg-gradient-to-br from-red-100 to-red-200 dark:from-red-900 dark:to-red-800 rounded-full flex items-center justify-center">
                                <svg class="w-8 h-8 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.507"/>
                                </svg>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-2">
                                Receber no WhatsApp
                            </h3>
                            <p class="text-gray-600 dark:text-gray-300 text-sm">
                                Receba atualizações sobre este post diretamente no seu WhatsApp
                            </p>
                        </div>
                        
                        <!-- Form -->
                        <form @submit.prevent="submitForm" class="space-y-4">
                            <!-- WhatsApp Field -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    Número do WhatsApp
                                </label>
                                <div class="relative">
                                    <input 
                                        v-model="form.whatsapp"
                                        type="tel" 
                                        placeholder="27999999999"
                                        maxlength="11"
                                        class="w-full px-4 py-3 pl-12 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                        :class="{
                                            'border-red-500 ring-2 ring-red-500 ring-opacity-50': errors.whatsapp,
                                            'border-green-500 ring-2 ring-green-500 ring-opacity-50': isWhatsAppValid && form.whatsapp
                                        }"
                                        @input="formatWhatsApp"
                                    />
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893A11.821 11.821 0 0020.885 3.507"/>
                                        </svg>
                                    </div>
                                </div>
                                <p v-if="errors.whatsapp" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                    {{ errors.whatsapp }}
                                </p>
                                <p v-else class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                    Formato: 27 + 9 dígitos (ES)
                                </p>
                            </div>
                            
                            <!-- Email Field -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    E-mail
                                </label>
                                <div class="relative">
                                    <input 
                                        v-model="form.email"
                                        type="email" 
                                        placeholder="seu@email.com"
                                        class="w-full px-4 py-3 pl-12 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-red-500 focus:border-transparent bg-white dark:bg-gray-700 text-gray-900 dark:text-white"
                                        :class="{
                                            'border-red-500 ring-2 ring-red-500 ring-opacity-50': errors.email,
                                            'border-green-500 ring-2 ring-green-500 ring-opacity-50': isEmailValid && form.email
                                        }"
                                    />
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                        </svg>
                                    </div>
                                </div>
                                <p v-if="errors.email" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                    {{ errors.email }}
                                </p>
                            </div>
                            
                            <!-- Submit Button -->
                            <button 
                                type="submit"
                                :disabled="!canSubmit || isSubmitting"
                                class="w-full px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold rounded-lg transition-all duration-200 disabled:opacity-50 disabled:cursor-not-allowed"
                                :class="{
                                    'hover:from-red-700 hover:to-red-800 transform hover:scale-105': canSubmit && !isSubmitting,
                                    'animate-pulse': isSubmitting
                                }"
                            >
                                <span v-if="isSubmitting" class="flex items-center justify-center">
                                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Enviando...
                                </span>
                                <span v-else>Receber Atualizações</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import axios from 'axios'

const props = defineProps({
    isOpen: {
        type: Boolean,
        default: false
    },
    postId: {
        type: Number,
        required: true
    }
})

const emit = defineEmits(['close'])

const form = ref({
    whatsapp: '',
    email: ''
})

const errors = ref({})
const isSubmitting = ref(false)
const isSuccess = ref(false)
const successMessage = ref('')

// Validações em tempo real
const isWhatsAppValid = computed(() => {
    return /^27\d{9}$/.test(form.value.whatsapp)
})

const isEmailValid = computed(() => {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(form.value.email)
})

const canSubmit = computed(() => {
    return isWhatsAppValid.value && isEmailValid.value && !isSubmitting.value
})

// Formatação do WhatsApp
const formatWhatsApp = (event) => {
    let value = event.target.value.replace(/\D/g, '')
    if (value.length > 11) {
        value = value.slice(0, 11)
    }
    form.value.whatsapp = value
    
    // Limpar erro se número ficar válido
    if (isWhatsAppValid.value && errors.value.whatsapp) {
        errors.value.whatsapp = null
    }
}

// Envio do formulário
const submitForm = async () => {
    if (!canSubmit.value) return
    
    isSubmitting.value = true
    errors.value = {}
    
    try {
        const response = await axios.post('/blog/subscribe', {
            blog_post_id: props.postId || 1, // Usar 1 como fallback padrão
            whatsapp: form.value.whatsapp,
            email: form.value.email
        })
        
        if (response.data.success) {
            isSuccess.value = true
            successMessage.value = response.data.message
            
            // Reset form
            form.value = {
                whatsapp: '',
                email: ''
            }
        }
    } catch (error) {
        if (error.response?.data?.errors) {
            errors.value = error.response.data.errors
        } else {
            errors.value = {
                general: 'Erro ao processar solicitação. Tente novamente.'
            }
        }
    } finally {
        isSubmitting.value = false
    }
}

// Fechar modal
const closeModal = () => {
    isSuccess.value = false
    errors.value = {}
    form.value = {
        whatsapp: '',
        email: ''
    }
    emit('close')
}

// Fechar com ESC
const handleKeydown = (event) => {
    if (event.key === 'Escape') {
        closeModal()
    }
}

// Adicionar listener para ESC quando modal abre
onMounted(() => {
    document.addEventListener('keydown', handleKeydown)
})

onUnmounted(() => {
    document.removeEventListener('keydown', handleKeydown)
})
</script>