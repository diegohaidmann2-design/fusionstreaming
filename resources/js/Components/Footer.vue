<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

const page = usePage();
const whatsapp = computed(() => page.props.whatsapp);

// Ano atual dinâmico
const currentYear = computed(() => new Date().getFullYear());
</script>

<template>
  <footer class="bg-black border-t border-gray-800 py-16">
    <div class="max-w-7xl mx-auto px-6">
      <div class="grid md:grid-cols-4 gap-8 mb-12">
        <!-- Company Info -->
        <div class="space-y-4">
          <div class="flex items-center space-x-2">
            <div class="w-8 h-8 bg-gradient-to-r from-red-600 to-red-500 rounded flex items-center justify-center">
              <i class="fas fa-play text-white text-sm"></i>
            </div>
            <span class="text-xl font-bold text-white">Fusion<span class="text-red-500">Streaming</span></span>
          </div>
          <p class="text-gray-400">
            Sua plataforma de streaming premium com +1700 canais e entretenimento ilimitado para toda família.
          </p>
          <div class="flex space-x-4">
            <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
              <i class="fab fa-facebook-f text-xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
              <i class="fab fa-instagram text-xl"></i>
            </a>
            <a href="#" class="text-gray-400 hover:text-red-500 transition-colors">
              <i class="fab fa-telegram text-xl"></i>
            </a>
            <a :href="`https://wa.me/${whatsapp.number}`" target="_blank" class="text-gray-400 hover:text-red-500 transition-colors">
              <i class="fab fa-whatsapp text-xl"></i>
            </a>
          </div>
        </div>

        <!-- Quick Links -->
        <div class="space-y-4">
          <h3 class="text-white font-semibold">Links Rápidos</h3>
          <div class="space-y-2">
            <Link href="/" class="block text-gray-400 hover:text-white transition-colors">Início</Link>
            <Link href="/planos" class="block text-gray-400 hover:text-white transition-colors">Planos</Link>
            <Link href="/servicos" class="block text-gray-400 hover:text-white transition-colors">Serviços</Link>
            <Link href="/contato" class="block text-gray-400 hover:text-white transition-colors">Contato</Link>
            <Link href="/blog" class="block text-gray-400 hover:text-white transition-colors">Blog</Link>
            <Link href="/chat" class="block text-gray-400 hover:text-white transition-colors">Chat</Link>
          </div>
        </div>

        <!-- Features -->
        <div class="space-y-4">
          <h3 class="text-white font-semibold">Recursos</h3>
          <div class="space-y-2">
            <p class="text-gray-400">+1700 canais premium</p>
            <p class="text-gray-400">+100.000 filmes e séries</p>
            <p class="text-gray-400">Canais PPV Premium</p>
            <p class="text-gray-400">Qualidade 4K disponível</p>
            <p class="text-gray-400">Suporte 24/7</p>
            <p class="text-gray-400">Teste grátis 6 horas</p>
          </div>
        </div>

        <!-- Support -->
        <div class="space-y-4">
          <h3 class="text-white font-semibold">Suporte</h3>
          <div class="space-y-2">
            <div class="flex items-center">
              <i class="fas fa-clock text-red-500 mr-2"></i>
              <p class="text-gray-400">Atendimento 24/7</p>
            </div>
            <div class="flex items-center">
              <i class="fab fa-whatsapp text-red-500 mr-2"></i>
              <p class="text-gray-400">{{ whatsapp.display_number }}</p>
            </div>
            <div class="flex items-center">
              <i class="fas fa-envelope text-red-500 mr-2"></i>
              <p class="text-gray-400">contato@fusionstreaming.site</p>
            </div>
            <div class="flex items-center">
              <i class="fas fa-headset text-red-500 mr-2"></i>
              <p class="text-gray-400">Suporte técnico especializado</p>
            </div>
          </div>
        </div>
      </div>

      <div class="border-t border-gray-800 pt-8 text-center">
        <div class="flex flex-col md:flex-row justify-between items-center">
          <div class="mb-4 md:mb-0">
            <p class="text-gray-400">
              © {{ currentYear }} Fusion Streaming. Todos os direitos reservados.
            </p>
            <p class="text-gray-500 text-sm mt-1">
              Plataforma de streaming premium IPTV
            </p>
          </div>
          <div class="flex items-center space-x-2 text-gray-500 text-sm">
            <span>Desenvolvido com</span>
            <i class="fas fa-heart text-red-500"></i>
            <span>por</span>
            <a href="https://dgsites.space/" target="_blank" class="text-red-500 hover:text-red-400 transition-colors font-medium">
              DG Sites
            </a>
          </div>
        </div>
      </div>
    </div>
  </footer>
</template>

<style scoped>
/* Smooth transitions */
* {
  transition: all 0.3s ease;
}

/* Social icons hover effect */
.fab:hover {
  transform: translateY(-2px);
}

/* Links hover effect */
a:hover {
  transform: translateX(5px);
}

/* Heart beat animation */
.fa-heart {
  animation: heartbeat 1.5s ease-in-out infinite;
}

@keyframes heartbeat {
  0% { transform: scale(1); }
  50% { transform: scale(1.1); }
  100% { transform: scale(1); }
}
</style>