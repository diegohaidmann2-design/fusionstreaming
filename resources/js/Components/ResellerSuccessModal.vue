<template>
  <div v-if="isOpen" class="fixed inset-0 z-[9999] overflow-y-auto" @click="$emit('close')">
    <!-- Overlay com blur -->
    <div class="fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm transition-opacity duration-300"></div>
    
    <!-- Modal Container -->
    <div class="flex items-center justify-center min-h-screen p-4">
      <div 
        class="relative bg-white rounded-2xl shadow-2xl w-full max-w-md mx-auto transform transition-all duration-300 scale-100 animate-modalSlideIn"
        @click.stop
      >
        <!-- Header -->
        <div class="bg-gradient-to-r from-green-500 to-green-600 p-6 text-white rounded-t-2xl relative text-center">
          <!-- Botão Fechar -->
          <button 
            @click="$emit('close')"
            class="absolute top-4 right-4 text-white hover:text-gray-200 transition-colors"
          >
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
          </button>
          
          <!-- Success Icon -->
          <div class="w-16 h-16 bg-white rounded-full flex items-center justify-center mx-auto mb-4 animate-bounce">
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
            </svg>
          </div>
          
          <h2 class="text-2xl font-bold">Formulário Enviado!</h2>
        </div>

        <!-- Content -->
        <div class="p-6 text-center space-y-6">
          <div class="animate-fadeInUp" style="animation-delay: 0.2s">
            <h3 class="text-xl font-semibold text-gray-800 mb-3">
              🚀 Quer Adiantar o Processo?
            </h3>
            <p class="text-gray-600 leading-relaxed font-medium">
              Já se cadastre no servidor da sua preferência e comece hoje mesmo!
            </p>
          </div>
          
          <div class="animate-fadeInUp space-y-4" style="animation-delay: 0.4s">
            <!-- Servidor Fusion -->
            <div class="bg-gradient-to-r from-red-50 to-orange-50 border border-red-200 rounded-lg p-4">
              <div class="flex items-center justify-center mb-3">
                <div class="w-8 h-8 bg-red-600 rounded-full flex items-center justify-center mr-3">
                  <i class="fas fa-rocket text-white text-sm"></i>
                </div>
                <span class="text-red-800 font-bold text-lg">Servidor Fusion</span>
              </div>
              <p class="text-red-700 text-sm mb-3">Premium Experience - +1700 canais em FullHD</p>
              <a 
                href="https://sistema.ftspanel.vip/#/rs/OALyyQGL4w/x2YD03kLQP" 
                target="_blank"
                class="w-full bg-red-600 hover:bg-red-700 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300 inline-block text-sm"
              >
                <i class="fas fa-external-link-alt mr-2"></i>
                Cadastrar no Fusion
              </a>
            </div>

            <!-- Servidor SlimTV -->
            <div class="bg-gradient-to-r from-blue-50 to-green-50 border border-blue-200 rounded-lg p-4">
              <div class="flex items-center justify-center mb-3">
                <div class="w-8 h-8 bg-blue-600 rounded-full flex items-center justify-center mr-3">
                  <i class="fas fa-dollar-sign text-white text-sm"></i>
                </div>
                <span class="text-blue-800 font-bold text-lg">Servidor SlimTV</span>
                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full ml-2">MELHOR CUSTO</span>
              </div>
              <p class="text-blue-700 text-sm mb-3">Melhor Preço no Crédito - Margem maximizada</p>
              <a 
                href="https://q.slimtv.in/#/rs/V4D34k9Waq/OALyeJlL4w" 
                target="_blank"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 px-4 rounded-lg font-semibold transition-all duration-300 inline-block text-sm"
              >
                <i class="fas fa-external-link-alt mr-2"></i>
                Cadastrar no SlimTV
              </a>
            </div>
          </div>

          <div class="animate-fadeInUp" style="animation-delay: 0.6s">
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
              <div class="flex items-center justify-center mb-2">
                <svg class="w-5 h-5 text-yellow-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <span class="text-yellow-800 font-semibold text-sm">Ainda assim...</span>
              </div>
              <p class="text-yellow-700 text-xs">
                Nossa equipe entrará em contato em <strong>até 24 horas</strong> para oferecer suporte completo e treinamento personalizado.
              </p>
            </div>
          </div>
        </div>

        <!-- Footer -->
        <div class="bg-gray-50 px-6 py-4 rounded-b-2xl">
          <div class="animate-fadeInUp" style="animation-delay: 0.8s">
            <button
              @click="$emit('close')"
              class="w-full bg-gradient-to-r from-red-600 to-red-700 hover:from-red-700 hover:to-red-800 text-white py-3 px-6 rounded-lg font-semibold transition-all duration-300 hover:shadow-lg hover:shadow-red-500/25 transform hover:scale-105"
            >
              <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
              </svg>
              Entendi, obrigado!
            </button>
          </div>
          
          <p class="text-xs text-gray-400 text-center mt-3 animate-fadeInUp" style="animation-delay: 1s">
            Você receberá uma confirmação por e-mail
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { defineProps, defineEmits, onMounted } from 'vue'

// Props
const props = defineProps({
  isOpen: {
    type: Boolean,
    default: false
  }
})

// Emits
const emit = defineEmits(['close'])

// Prevent body scroll when modal is open
onMounted(() => {
  const handleEscape = (e) => {
    if (e.key === 'Escape' && props.isOpen) {
      emit('close')
    }
  }
  
  document.addEventListener('keydown', handleEscape)
  
  if (props.isOpen) {
    document.body.style.overflow = 'hidden'
  }
  
  return () => {
    document.removeEventListener('keydown', handleEscape)
    document.body.style.overflow = ''
  }
})

// Watch for open state changes
import { watch } from 'vue'
watch(() => props.isOpen, (isOpen) => {
  if (isOpen) {
    document.body.style.overflow = 'hidden'
  } else {
    document.body.style.overflow = ''
  }
})
</script>

<style scoped>
@keyframes modalSlideIn {
  from {
    opacity: 0;
    transform: translateY(-20px) scale(0.95);
  }
  to {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes fadeInUp {
  from {
    opacity: 0;
    transform: translateY(20px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

.animate-modalSlideIn {
  animation: modalSlideIn 0.4s ease-out forwards;
}

.animate-fadeInUp {
  opacity: 0;
  animation: fadeInUp 0.6s ease-out forwards;
}

/* Smooth transitions */
.transition-all {
  transition: all 0.3s ease;
}

/* Hover effects */
.transform:hover {
  transform: scale(1.02);
}
</style>