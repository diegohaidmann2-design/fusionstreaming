<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
const mobileMenuOpen = ref(false);

// Define o emit para comunicar com o componente pai
defineEmits(['openChatModal']);

// Função para verificar se a página atual corresponde ao path
const isCurrentPage = (path) => {
  const currentPath = page.url
  if (path === '/') {
    return currentPath === '/' || currentPath === ''
  }
  return currentPath === path || currentPath.startsWith(path + '/')
};

const scrollToTestForm = () => {
  // Verifica se está na página inicial
  const currentPath = page.url;
  if (currentPath === '/' || currentPath === '') {
    // Se estiver na página inicial, faz scroll para a seção
    const element = document.getElementById('test-form-section');
    if (element) {
      element.scrollIntoView({ behavior: 'smooth' });
    }
  } else {
    // Se estiver em outra página, redireciona para a página inicial com âncora
    window.location.href = '/#test-form-section';
  }
};

const scrollToTestFormMobile = () => {
  // Primeiro executa o scroll
  scrollToTestForm();
  // Depois fecha o menu mobile com um pequeno delay
  setTimeout(() => {
    mobileMenuOpen.value = false;
  }, 100);
};
</script>

<template>
  <header class="fixed top-0 w-full z-50 bg-black/90 backdrop-blur-sm border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <!-- Logo -->
      <Link href="/" class="flex items-center space-x-2">
        <div class="w-8 h-8 bg-gradient-to-r from-red-600 to-red-500 rounded flex items-center justify-center">
          <i class="fas fa-play text-white text-sm"></i>
        </div>
        <span class="text-xl font-bold text-white">Fusion<span class="text-red-500">Streaming</span></span>
      </Link>
      
      <!-- Desktop Navigation -->
      <nav class="hidden md:flex items-center space-x-8">
        <!-- Botão Painel para admin logado -->
        <Link
          v-if="$page.props.auth?.user"
          href="/admin"
          :class="[
            'relative px-4 py-2 rounded-lg transition-all duration-300 cursor-pointer bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold shadow-lg hover:from-red-700 hover:to-red-800 hover:shadow-xl transform hover:scale-105',
            isCurrentPage('/admin') ? 'ring-2 ring-red-400' : ''
          ]"
        >
          <i class="fas fa-cog mr-2"></i>
          Painel
        </Link>
        
        <Link
          href="/"
          :class="[
            'text-white hover:text-red-500 transition-colors cursor-pointer',
            isCurrentPage('/') ? 'text-red-500' : ''
          ]"
        >
          Início
        </Link>
        <Link
          href="/planos"
          :class="[
            'text-gray-300 hover:text-red-500 transition-colors cursor-pointer',
            isCurrentPage('/planos') ? 'text-red-500' : ''
          ]"
        >
          Planos
        </Link>
        <Link
          href="/#faq"
          class="text-gray-300 hover:text-red-500 transition-colors cursor-pointer"
        >
          FAQ
        </Link>
        <Link
          href="/servicos"
          :class="[
            'text-gray-300 hover:text-red-500 transition-colors cursor-pointer',
            isCurrentPage('/servicos') ? 'text-red-500' : ''
          ]"
        >
          Seja um Revendedor
        </Link>
        <Link
          href="/contato"
          :class="[
            'text-gray-300 hover:text-red-500 transition-colors cursor-pointer',
            isCurrentPage('/contato') ? 'text-red-500' : ''
          ]"
        >
          Contato
        </Link>
        <Link
          href="/blog"
          :class="[
            'text-gray-300 hover:text-red-500 transition-colors cursor-pointer',
            isCurrentPage('/blog') ? 'text-red-500' : ''
          ]"
        >
          Blog
        </Link>
      </nav>
      
      <!-- Desktop Action Buttons -->
      <div class="hidden md:flex items-center space-x-4">
        <button @click="scrollToTestForm" class="bg-red-600 hover:bg-red-700 text-white px-6 py-2 transition-all duration-300 hover:shadow-lg hover:shadow-red-500/25 cursor-pointer whitespace-nowrap rounded-lg">
          Teste Grátis
        </button>
      </div>

      <!-- Mobile Menu Button -->
      <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden text-white hover:text-red-500 transition-colors p-2">
        <i :class="mobileMenuOpen ? 'fas fa-times' : 'fas fa-bars'" class="text-xl"></i>
      </button>
    </div>

    <!-- Mobile Menu -->
    <div v-show="mobileMenuOpen" class="md:hidden bg-black/95 backdrop-blur-sm border-t border-gray-800">
      <nav class="max-w-7xl mx-auto px-6 py-4 space-y-4">
        <!-- Botão Painel Mobile para admin logado -->
        <Link
          v-if="$page.props.auth?.user"
          href="/admin"
          @click="mobileMenuOpen = false"
          class="block px-4 py-3 rounded-lg bg-gradient-to-r from-red-600 to-red-700 text-white font-semibold shadow-lg text-center"
        >
          <i class="fas fa-cog mr-2"></i>
          Painel Administrativo
        </Link>
        
        <Link href="/" @click="mobileMenuOpen = false" :class="['block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2', isCurrentPage('/') ? 'text-red-500' : '']">Início</Link>
        <Link href="/planos" @click="mobileMenuOpen = false" :class="['block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2', isCurrentPage('/planos') ? 'text-red-500' : '']">Planos</Link>
        <a href="/#faq" @click="mobileMenuOpen = false" class="block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2">FAQ</a>
        <Link href="/servicos" @click="mobileMenuOpen = false" :class="['block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2', isCurrentPage('/servicos') ? 'text-red-500' : '']">Seja um Revendedor</Link>
        <Link href="/contato" @click="mobileMenuOpen = false" :class="['block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2', isCurrentPage('/contato') ? 'text-red-500' : '']">Contato</Link>
        <Link href="/blog" @click="mobileMenuOpen = false" :class="['block text-gray-300 hover:text-red-500 transition-colors cursor-pointer py-2', isCurrentPage('/blog') ? 'text-red-500' : '']">Blog</Link>
        <div class="pt-4 border-t border-gray-700 space-y-3">
          <button @click="scrollToTestFormMobile" class="bg-red-600 hover:bg-red-700 text-white px-6 py-3 w-full transition-all duration-300 hover:shadow-lg hover:shadow-red-500/25 cursor-pointer rounded-lg">
            Teste Grátis
          </button>
        </div>
      </nav>
    </div>
  </header>
</template>

<style scoped>
/* Smooth transitions */
* {
  transition: all 0.3s ease;
}

/* Mobile menu animation */
nav {
  animation: slideDown 0.3s ease-out;
}

@keyframes slideDown {
  from {
    opacity: 0;
    transform: translateY(-10px);
  }
  to {
    opacity: 1;
    transform: translateY(0);
  }
}

/* Logo hover effect */
.flex:hover .w-8 {
  transform: rotate(360deg);
}

/* Button glow effect */
.bg-red-600:hover {
  box-shadow: 0 0 20px rgba(220, 38, 38, 0.3);
}
</style>