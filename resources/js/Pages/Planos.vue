<script setup>
import { ref, defineProps } from 'vue';
import { Head } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import WhatsAppWidget from '@/Components/WhatsAppWidget.vue';
import ChatModal from '@/Components/ChatModal.vue';
import { useCineEffects } from '@/Composables/useCineEffects';

// Props para dados do Laravel
const props = defineProps({
  seo: Object,
  csrfToken: String,
  user: Object,
});

// Cinematic scroll system (reveals + progress bar)
const { scrollProgress } = useCineEffects();

// Chat modal state
const showChatModal = ref(false);
const chatButtonClicked = ref(false);

const openChatModalWithProtection = () => {
  if (chatButtonClicked.value) return;
  chatButtonClicked.value = true;
  showChatModal.value = true;
  setTimeout(() => {
    chatButtonClicked.value = false;
  }, 3000);
};

// Plan comparison
const plans = ref([
  {
    name: '1 TELA - SEM ADULTO',
    price: '29,99',
    period: 'mês',
    description: 'Perfeito para começar sua jornada no streaming premium',
    features: [
      '+1700 canais em FullHD',
      '+80.000 filmes e séries',
      '1 tela simultânea',
      'Suporte técnico 24h',
      'App móvel incluído',
      'Sem canais adultos'
    ],
    highlight: false,
    badge: 'CUSTO-BENEFÍCIO'
  },
  {
    name: '2 TELAS - COM ADULTO',
    price: '35,00',
    period: 'mês',
    description: 'A experiência completa de streaming para toda família',
    features: [
      '+1700 canais em Full HD',
      '+100.000 filmes e séries',
      '2 telas simultâneas',
      'Canais PPV Premium inclusos',
      'DAZN, UFC, Caze TV',
      'Teste gratuito 6 horas',
      '4K disponível',
      '+120 canais adultos inclusos'
    ],
    highlight: true,
    badge: 'MAIS POPULAR'
  },
  {
    name: '2 TELAS - COM ADULTO',
    price: '335,99',
    period: 'Anual',
    description: 'O máximo em entretenimento premium',
    features: [
      '+1700 canais em Full HD',
      '+100.000 filmes e séries',
      '2 telas simultâneas',
      'Todos os PPV Premium',
      'Teste gratuito 6 horas',
      'Qualidade 1080p/4K',
      '+120 canais adultos inclusos',
      'Suporte VIP prioritário'
    ],
    highlight: false,
    badge: 'ANUAL'
  }
]);

const benefits = ref([
  { icon: 'fas fa-server', title: 'Servidores Premium', text: 'Infraestrutura de alta performance com 99.9% de uptime garantido para streaming ininterrupto.' },
  { icon: 'fas fa-shield-alt', title: 'Segurança Total', text: 'Conexões criptografadas e proteção avançada para sua privacidade e dados pessoais.' },
  { icon: 'fas fa-mobile-alt', title: 'Multi-Dispositivos', text: 'Assista em qualquer lugar: Smart TV, celular, tablet, computador e muito mais.' },
  { icon: 'fas fa-headset', title: 'Suporte Expert', text: 'Atendimento especializado 24/7 para resolver qualquer questão rapidamente.' },
  { icon: 'fas fa-sync', title: 'Atualizações Automáticas', text: 'Catálogo sempre atualizado com os últimos lançamentos e conteúdos exclusivos.' },
  { icon: 'fas fa-dollar-sign', title: 'Sem Taxas Ocultas', text: 'Preços transparentes, sem contratos de fidelidade ou taxas de cancelamento.' }
]);

const scrollToTestForm = () => {
  const element = document.getElementById('contact-section');
  if (element) element.scrollIntoView({ behavior: 'smooth' });
};
</script>

<template>
  <div class="cine-page font-inter" data-testid="planos-page">
    <Head>
      <title>{{ seo?.title || 'Planos - Fusion Streaming' }}</title>
      <meta name="description" :content="seo?.description || 'Planos de streaming premium'" />
      <meta name="keywords" :content="seo?.keywords || 'streaming, planos, iptv'" />
      <link rel="canonical" :href="seo?.canonical || '/planos'" />
    </Head>

    <!-- Scroll progress + film grain -->
    <div class="cine-scroll-progress" :style="{ width: scrollProgress + '%' }"></div>
    <div class="film-grain"></div>

    <Header />

    <!-- Hero Section -->
    <section class="cine-hero relative pt-36 pb-24 overflow-hidden">
      <div class="cine-hero-bg cine-parallax absolute inset-0">
        <img src="/images/fusioniptv-hero.jpg" alt="Fusion Streaming Background" class="w-full h-full object-cover object-center" />
      </div>
      <div class="cine-grad-bottom absolute inset-0"></div>
      <div class="cine-vignette absolute inset-0"></div>
      <div class="cine-orb" style="top: 30%; left: 70%; transform: translate(-50%,-50%);"></div>

      <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-6 max-w-4xl mx-auto">
          <span class="cine-badge reveal reveal-up"><i class="fas fa-crown"></i> PLANOS PREMIUM</span>
          <h1 class="cine-title text-4xl sm:text-5xl lg:text-7xl font-extrabold reveal reveal-up">
            Escolha Seu <span class="gradient-text">Plano Premium</span>
          </h1>
          <p class="text-lg sm:text-2xl text-white/70 max-w-3xl mx-auto leading-relaxed reveal reveal-up">
            Entretenimento ilimitado com qualidade cinematográfica e ativação imediata.
          </p>
          <div class="flex flex-wrap justify-center gap-3 mt-8 reveal reveal-up">
            <span class="cine-badge--ghost cine-badge"><i class="fas fa-infinity"></i> Sem Contratos</span>
            <span class="cine-badge"><i class="fas fa-gift"></i> Teste Grátis 6h</span>
            <span class="cine-badge--ghost cine-badge"><i class="fas fa-bolt"></i> Ativação Imediata</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Pricing Plans -->
    <section class="py-24 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Nossos Planos Premium</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Escolha o plano ideal para sua necessidade</p>
        </div>

        <div class="grid lg:grid-cols-3 gap-8 max-w-6xl mx-auto items-stretch stagger">
          <div
            v-for="(plan, index) in plans"
            :key="index"
            :data-testid="`plan-card-${index}`"
            :class="[
              'cine-card plan-card reveal reveal-up rounded-2xl p-8 flex flex-col',
              plan.highlight ? 'plan-popular border-red-500/60 lg:scale-105 lg:-translate-y-2' : ''
            ]"
          >
            <div v-if="plan.badge" class="absolute -top-4 left-1/2 transform -translate-x-1/2">
              <span :class="['px-4 py-1.5 rounded-full font-bold text-xs tracking-wide', plan.highlight ? 'cine-badge--solid cine-badge' : 'cine-badge']">
                {{ plan.badge }}
              </span>
            </div>

            <div class="text-center mb-8 pt-2">
              <h3 class="text-xl font-bold mb-4 text-white">{{ plan.name }}</h3>
              <div class="mb-3">
                <span class="text-5xl font-extrabold text-white price-glow">R$ {{ plan.price }}</span>
                <span class="text-white/50 text-lg">/{{ plan.period }}</span>
              </div>
              <p class="text-white/55 text-sm">{{ plan.description }}</p>
            </div>

            <div class="space-y-3 mb-8 flex-1">
              <div v-for="(feature, fIndex) in plan.features" :key="fIndex" class="flex items-center">
                <span class="icon-badge icon-badge--sm icon-badge--round mr-3 flex-shrink-0" style="width:22px;height:22px;border-radius:9999px;">
                  <i class="fas fa-check text-[10px]"></i>
                </span>
                <span class="text-white/75 text-sm">{{ feature }}</span>
              </div>
            </div>

            <button
              @click="scrollToTestForm"
              :data-testid="`plan-cta-${index}`"
              :class="[
                'glow-btn w-full py-4 px-6 rounded-lg font-semibold',
                plan.highlight ? 'cine-btn-primary' : 'cine-btn-ghost'
              ]"
            >
              Escolher Plano
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Comparison Table -->
    <section class="py-24 bg-[#050505]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Compare os Planos</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Veja todas as diferenças lado a lado</p>
        </div>

        <div class="overflow-x-auto reveal reveal-zoom">
          <table class="w-full cine-card rounded-2xl overflow-hidden">
            <thead>
              <tr class="bg-gradient-to-r from-red-700 to-red-600">
                <th class="text-left p-6 text-white font-semibold">Recursos</th>
                <th class="text-center p-6 text-white font-semibold">Starter</th>
                <th class="text-center p-6 text-white font-semibold bg-red-800/60">Premium</th>
                <th class="text-center p-6 text-white font-semibold">Ultimate</th>
              </tr>
            </thead>
            <tbody class="text-white/75">
              <tr class="border-b border-white/10">
                <td class="p-6 font-semibold text-white">Canais HD/Full HD</td>
                <td class="text-center p-6">+1000</td>
                <td class="text-center p-6 bg-red-900/20 text-white font-semibold">+1700</td>
                <td class="text-center p-6">Todos</td>
              </tr>
              <tr class="border-b border-white/10">
                <td class="p-6 font-semibold text-white">Filmes e Séries</td>
                <td class="text-center p-6">+50.000</td>
                <td class="text-center p-6 bg-red-900/20 text-white font-semibold">+100.000</td>
                <td class="text-center p-6">Ilimitado</td>
              </tr>
              <tr class="border-b border-white/10">
                <td class="p-6 font-semibold text-white">Telas Simultâneas</td>
                <td class="text-center p-6">2</td>
                <td class="text-center p-6 bg-red-900/20 text-white font-semibold">5</td>
                <td class="text-center p-6">10</td>
              </tr>
              <tr class="border-b border-white/10">
                <td class="p-6 font-semibold text-white">Canais PPV Premium</td>
                <td class="text-center p-6"><i class="fas fa-times text-white/30"></i></td>
                <td class="text-center p-6 bg-red-900/20"><i class="fas fa-check text-red-500"></i></td>
                <td class="text-center p-6"><i class="fas fa-check text-red-500"></i></td>
              </tr>
              <tr class="border-b border-white/10">
                <td class="p-6 font-semibold text-white">Qualidade 4K/8K</td>
                <td class="text-center p-6"><i class="fas fa-times text-white/30"></i></td>
                <td class="text-center p-6 bg-red-900/20 text-white font-semibold">4K</td>
                <td class="text-center p-6">4K + 8K</td>
              </tr>
              <tr>
                <td class="p-6 font-semibold text-white">Suporte</td>
                <td class="text-center p-6">24h</td>
                <td class="text-center p-6 bg-red-900/20 text-white font-semibold">VIP</td>
                <td class="text-center p-6">Dedicado</td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- Benefits -->
    <section class="py-24 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Por Que Escolher a <span class="gradient-text">Fusion?</span></h2>
          <p class="text-xl text-white/60 reveal reveal-up">Tecnologia de ponta para máxima qualidade</p>
        </div>

        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 stagger">
          <div v-for="(b, i) in benefits" :key="i" class="cine-card reveal reveal-up rounded-2xl p-8" :data-testid="`benefit-${i}`">
            <div class="icon-badge mb-6"><i :class="b.icon" class="text-xl"></i></div>
            <h3 class="text-xl font-semibold mb-3 text-white">{{ b.title }}</h3>
            <p class="text-white/60 leading-relaxed">{{ b.text }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section id="contact-section" class="relative py-24 overflow-hidden bg-[#050505]">
      <div class="cine-orb" style="top: 50%; left: 50%; transform: translate(-50%,-50%); opacity:0.5;"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="cine-title text-3xl sm:text-5xl font-bold text-white mb-6 reveal reveal-up">Pronto para <span class="gradient-text">Começar?</span></h2>
        <p class="text-xl text-white/70 mb-10 reveal reveal-up">
          Teste nossa plataforma gratuitamente por 6 horas e descubra por que somos a melhor escolha em streaming premium.
        </p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center max-w-md mx-auto reveal reveal-up">
          <a href="/#test-form-section" data-testid="cta-test-free" class="glow-btn cine-btn-primary px-8 py-4 rounded-lg font-semibold text-center">
            <i class="fas fa-gift mr-2"></i> Teste Grátis 6h
          </a>
          <a href="/contato" data-testid="cta-specialist" class="glow-btn cine-btn-ghost px-8 py-4 rounded-lg font-semibold text-center">
            <i class="fas fa-headset mr-2"></i> Falar com Especialista
          </a>
        </div>
      </div>
    </section>

    <Footer />
    <WhatsAppWidget @openChat="openChatModalWithProtection" />
    <ChatModal :isOpen="showChatModal" @close="showChatModal = false" />
  </div>
</template>
