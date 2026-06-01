<script setup>
import { ref, defineProps, computed } from 'vue';
import { Head, Link, useForm, usePage } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import ChatModal from '@/Components/ChatModal.vue';
import WhatsAppWidget from '@/Components/WhatsAppWidget.vue';
import { useCineEffects } from '@/Composables/useCineEffects';

const page = usePage();
const whatsapp = computed(() => page.props.whatsapp);

const props = defineProps({
  seo: Object,
  csrfToken: String,
  user: Object,
  captcha: Object,
});

const { scrollProgress } = useCineEffects();

// Chat modal state
const showChatModal = ref(false);
const chatButtonClicked = ref(false);

// Email form
const emailForm = useForm({
  name: '',
  email: '',
  phone: '',
  subject: '',
  message: '',
  captcha_answer: ''
});

const errors = computed(() => emailForm.errors || {});
const showSuccessMessage = ref(false);

const formatPhone = (value) => {
  const numbers = value.replace(/\D/g, '');
  if (numbers.length <= 2) {
    return `(${numbers}`;
  } else if (numbers.length <= 7) {
    return `(${numbers.slice(0, 2)}) ${numbers.slice(2)}`;
  } else {
    return `(${numbers.slice(0, 2)}) ${numbers.slice(2, 7)}-${numbers.slice(7, 11)}`;
  }
};

const validatePhone = (phone) => {
  const phoneRegex = /^\(\d{2}\)\s\d{4,5}-\d{4}$/;
  return phoneRegex.test(phone);
};

const submitEmailForm = () => {
  if (!validatePhone(emailForm.phone)) {
    emailForm.setError('phone', 'Por favor, insira um número válido no formato (XX) XXXXX-XXXX');
    return;
  }

  emailForm.post('/contato', {
    preserveScroll: true,
    onSuccess: () => {
      emailForm.reset();
      showSuccessMessage.value = true;
      setTimeout(() => {
        showSuccessMessage.value = false;
      }, 8000);
    },
    onError: () => {}
  });
};

const openChatModalWithProtection = () => {
  if (chatButtonClicked.value) return;
  chatButtonClicked.value = true;
  showChatModal.value = true;
  setTimeout(() => {
    chatButtonClicked.value = false;
  }, 3000);
};

const stats = ref([
  { value: '24h', label: 'Atendimento contínuo' },
  { value: '<5min', label: 'Tempo de resposta' },
  { value: '98%', label: 'Satisfação' },
  { value: '+5000', label: 'Clientes atendidos' }
]);

const faqs = ref([
  { q: 'Como faço para contratar?', a: 'Entre em contato via WhatsApp e nossa equipe te ajudará com todo o processo de contratação e configuração.' },
  { q: 'Posso testar antes de assinar?', a: 'Sim! Oferecemos teste grátis de 6 horas para você conhecer todos os nossos recursos premium.' },
  { q: 'Qual o tempo de resposta do suporte?', a: 'Nosso suporte via WhatsApp responde em menos de 5 minutos durante horário comercial e até 30 minutos fora do horário.' }
]);
</script>

<template>
  <div class="cine-page font-inter" data-testid="contato-page">
    <Head>
      <title>{{ seo?.title || 'Contato - Fusion Streaming | Suporte Premium 24/7' }}</title>
      <meta name="description" :content="seo?.description || 'Entre em contato com nossa equipe especializada em streaming premium.'" />
      <meta name="keywords" :content="seo?.keywords || 'fusion streaming contato, suporte iptv, atendimento streaming'" />
      <link rel="canonical" :href="seo?.canonical || '/contato'" />
    </Head>

    <div class="cine-scroll-progress" :style="{ width: scrollProgress + '%' }"></div>
    <div class="film-grain"></div>

    <Header />

    <!-- Hero -->
    <section class="cine-hero relative pt-36 pb-24 overflow-hidden">
      <div class="cine-hero-bg cine-parallax absolute inset-0">
        <img src="/images/fusioniptv-hero.jpg" alt="Fusion Streaming - Contato" class="w-full h-full object-cover object-center" />
      </div>
      <div class="cine-grad-bottom absolute inset-0"></div>
      <div class="cine-vignette absolute inset-0"></div>
      <div class="cine-orb" style="top: 30%; left: 72%; transform: translate(-50%,-50%);"></div>

      <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-6 max-w-4xl mx-auto">
          <span class="cine-badge reveal reveal-up"><i class="fas fa-headset"></i> SUPORTE 24/7</span>
          <h1 class="cine-title text-4xl sm:text-5xl lg:text-7xl font-extrabold reveal reveal-up">
            <span class="gradient-text">Fale Conosco</span>
          </h1>
          <p class="text-lg sm:text-2xl text-white/70 max-w-3xl mx-auto leading-relaxed reveal reveal-up">
            Suporte especializado 24/7 para sua experiência premium de streaming.
          </p>
          <div class="flex flex-wrap justify-center gap-3 mt-8 reveal reveal-up">
            <span class="cine-badge"><i class="fab fa-whatsapp"></i> WhatsApp Direto</span>
            <span class="cine-badge--ghost cine-badge"><i class="fas fa-bolt"></i> Resposta Imediata</span>
            <span class="cine-badge"><i class="fas fa-tools"></i> Suporte Técnico</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Methods -->
    <section class="py-24 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Canais de Atendimento</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Escolha a melhor forma de falar conosco</p>
        </div>

        <div class="grid md:grid-cols-3 gap-8 max-w-5xl mx-auto stagger">
          <!-- WhatsApp -->
          <div class="cine-card reveal reveal-up rounded-2xl p-8 text-center relative" data-testid="contact-whatsapp">
            <div class="absolute -top-4 left-1/2 transform -translate-x-1/2">
              <span class="cine-badge--solid cine-badge text-xs">PREFERIDO</span>
            </div>
            <div class="icon-badge icon-badge--round mx-auto mb-6"><i class="fab fa-whatsapp text-2xl"></i></div>
            <h3 class="text-2xl font-bold text-white mb-3">WhatsApp</h3>
            <p class="text-white/55 mb-6">Atendimento direto e personalizado via WhatsApp</p>
            <div class="mb-6">
              <p class="text-2xl font-bold text-white mb-1">{{ whatsapp.display_number }}</p>
              <p class="text-sm text-white/45">Disponível 24h por dia</p>
            </div>
            <button
              @click="openChatModalWithProtection"
              :disabled="chatButtonClicked"
              data-testid="contact-whatsapp-btn"
              class="glow-btn cine-btn-primary w-full py-3 px-6 rounded-lg font-semibold"
              :class="{ 'opacity-70 pointer-events-none': chatButtonClicked }"
            >
              <i v-if="chatButtonClicked" class="fas fa-spinner fa-spin mr-2"></i>
              <i v-else class="fab fa-whatsapp mr-2"></i>
              {{ chatButtonClicked ? 'Abrindo Chat...' : 'Conversar Agora' }}
            </button>
          </div>

          <!-- Suporte Técnico -->
          <div class="cine-card reveal reveal-up rounded-2xl p-8 text-center" data-testid="contact-support">
            <div class="icon-badge icon-badge--round mx-auto mb-6"><i class="fas fa-headset text-2xl"></i></div>
            <h3 class="text-2xl font-bold text-white mb-3">Suporte Técnico</h3>
            <p class="text-white/55 mb-6">Ajuda especializada para configuração e resolução de problemas</p>
            <div class="mb-6">
              <p class="text-xl font-bold text-white mb-1">Suporte Premium</p>
              <p class="text-sm text-white/45">Segunda a Domingo - 24h</p>
            </div>
            <a href="#contact-form" data-testid="contact-support-btn" class="glow-btn cine-btn-ghost w-full py-3 px-6 rounded-lg font-semibold block">
              <i class="fas fa-tools mr-2"></i> Solicitar Suporte
            </a>
          </div>

          <!-- Vendas -->
          <div class="cine-card reveal reveal-up rounded-2xl p-8 text-center" data-testid="contact-sales">
            <div class="icon-badge icon-badge--round mx-auto mb-6"><i class="fas fa-shopping-cart text-2xl"></i></div>
            <h3 class="text-2xl font-bold text-white mb-3">Vendas</h3>
            <p class="text-white/55 mb-6">Tire dúvidas sobre planos e faça sua assinatura</p>
            <div class="mb-6">
              <p class="text-xl font-bold text-white mb-2">Consultoria Premium</p>
              <ul class="text-sm text-white/50 space-y-1">
                <li>Planos personalizados</li>
                <li>Teste grátis 6h</li>
                <li>Demonstração ao vivo</li>
              </ul>
            </div>
            <Link :href="route('planos')" data-testid="contact-sales-btn" class="glow-btn cine-btn-primary w-full py-3 px-6 rounded-lg font-semibold block">
              <i class="fas fa-star mr-2"></i> Consultar Planos
            </Link>
          </div>
        </div>
      </div>
    </section>

    <!-- Stats -->
    <section class="py-20 bg-[#050505]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center stagger">
          <div v-for="(s, i) in stats" :key="i" class="cine-card reveal reveal-zoom rounded-2xl p-6" :data-testid="`stat-${i}`">
            <div class="text-3xl font-extrabold text-white price-glow mb-2">{{ s.value }}</div>
            <p class="text-white/60 text-sm">{{ s.label }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Contact Form -->
    <section id="contact-form" class="py-24 bg-[#0a0a0c]">
      <div class="max-w-3xl mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Envie uma Mensagem</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Nossa equipe responderá em até 24 horas</p>
        </div>

        <!-- Success -->
        <div v-if="$page.props.flash?.success || showSuccessMessage" class="mb-6 p-6 cine-card rounded-xl border-red-500/40" style="box-shadow: 0 0 30px rgba(239,68,68,0.2);" data-testid="contact-success">
          <div class="flex items-center justify-center space-x-3">
            <span class="icon-badge icon-badge--round" style="width:40px;height:40px;"><i class="fas fa-check"></i></span>
            <div class="flex-1">
              <h3 class="font-bold text-lg mb-1 text-white">Mensagem Enviada!</h3>
              <p class="text-white/70">{{ $page.props.flash?.success || 'Sua mensagem foi enviada com sucesso! Nossa equipe entrará em contato em breve.' }}</p>
            </div>
          </div>
        </div>

        <div v-if="$page.props.flash?.error" class="mb-6 p-4 cine-card rounded-lg border-red-600/50 text-red-300" data-testid="contact-error">
          <i class="fas fa-exclamation-circle mr-2"></i> {{ $page.props.flash.error }}
        </div>

        <div class="cine-card rounded-2xl p-8 reveal reveal-up">
          <form @submit.prevent="submitEmailForm" class="space-y-6" data-testid="contact-form">
            <div class="grid md:grid-cols-2 gap-6">
              <div>
                <label for="name" class="block text-white font-semibold mb-2">Nome Completo</label>
                <input type="text" id="name" v-model="emailForm.name" required class="cine-input" :class="{ 'is-invalid': errors.name }" placeholder="Seu nome completo" data-testid="contact-name" />
                <div v-if="errors.name" class="text-red-400 text-sm mt-1">{{ errors.name }}</div>
              </div>
              <div>
                <label for="phone" class="block text-white font-semibold mb-2">WhatsApp <span class="text-red-400">*</span></label>
                <input type="tel" id="phone" v-model="emailForm.phone" @input="emailForm.phone = formatPhone($event.target.value)" required maxlength="15" class="cine-input" :class="{ 'is-invalid': errors.phone, 'is-valid': emailForm.phone && validatePhone(emailForm.phone) }" placeholder="(11) 91234-5678" data-testid="contact-phone" />
                <div v-if="errors.phone" class="text-red-400 text-sm mt-1 flex items-center"><i class="fas fa-exclamation-triangle mr-1"></i>{{ errors.phone }}</div>
                <div v-else-if="emailForm.phone && validatePhone(emailForm.phone)" class="text-red-300 text-sm mt-1 flex items-center"><i class="fas fa-check-circle mr-1"></i>Número válido</div>
              </div>
            </div>

            <div>
              <label for="email" class="block text-white font-semibold mb-2">E-mail</label>
              <input type="email" id="email" v-model="emailForm.email" required class="cine-input" :class="{ 'is-invalid': errors.email }" placeholder="seu@email.com" data-testid="contact-email" />
              <div v-if="errors.email" class="text-red-400 text-sm mt-1">{{ errors.email }}</div>
            </div>

            <div>
              <label for="subject" class="block text-white font-semibold mb-2">Assunto</label>
              <select id="subject" v-model="emailForm.subject" required class="cine-input" :class="{ 'is-invalid': errors.subject }" data-testid="contact-subject">
                <option value="">Selecione um assunto</option>
                <option value="duvida_tecnica">Dúvida Técnica</option>
                <option value="problemas_transmissao">Problemas na Transmissão</option>
                <option value="informacoes_planos">Informações sobre Planos</option>
                <option value="cancelamento">Cancelamento</option>
                <option value="sugestao">Sugestão</option>
                <option value="outros">Outros</option>
              </select>
              <div v-if="errors.subject" class="text-red-400 text-sm mt-1">{{ errors.subject }}</div>
            </div>

            <div>
              <label for="message" class="block text-white font-semibold mb-2">Mensagem</label>
              <textarea id="message" v-model="emailForm.message" required rows="6" class="cine-input resize-none" :class="{ 'is-invalid': errors.message }" placeholder="Descreva sua dúvida ou solicitação..." data-testid="contact-message"></textarea>
              <div v-if="errors.message" class="text-red-400 text-sm mt-1">{{ errors.message }}</div>
            </div>

            <!-- Captcha -->
            <div class="cine-card rounded-lg p-4 border-red-500/20">
              <label class="block text-white font-semibold mb-3">
                <i class="fas fa-shield-alt mr-2 text-red-400"></i>
                Verificação Anti-Robô <span class="text-red-400">*</span>
              </label>
              <div class="flex items-center space-x-4">
                <div class="bg-white/5 px-4 py-2 rounded-lg border border-white/15">
                  <span class="text-lg font-bold text-white">{{ captcha?.question || '0 + 0 = ?' }}</span>
                </div>
                <input type="number" v-model="emailForm.captcha_answer" required min="0" max="20" class="cine-input w-24 text-center" :class="{ 'is-invalid': errors.captcha_answer }" placeholder="?" data-testid="contact-captcha" />
              </div>
              <p class="text-sm text-white/45 mt-2">Resolva a operação matemática para confirmar que você não é um robô.</p>
              <div v-if="errors.captcha_answer" class="text-red-400 text-sm mt-2 flex items-center"><i class="fas fa-exclamation-triangle mr-1"></i>{{ errors.captcha_answer }}</div>
            </div>

            <button type="submit" :disabled="emailForm.processing" class="glow-btn cine-btn-primary w-full py-4 px-6 rounded-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed" data-testid="contact-submit">
              <span v-if="emailForm.processing"><i class="fas fa-spinner fa-spin mr-2"></i> Enviando...</span>
              <span v-else><i class="fas fa-paper-plane mr-2"></i> Enviar Mensagem</span>
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="py-24 bg-[#050505]">
      <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Dúvidas Frequentes</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Respostas rápidas para as principais questões</p>
        </div>
        <div class="space-y-4 stagger">
          <div v-for="(f, i) in faqs" :key="i" class="faq-item cine-card reveal reveal-up rounded-lg p-6" :data-testid="`faq-${i}`">
            <h3 class="text-white font-semibold text-lg mb-2">{{ f.q }}</h3>
            <p class="text-white/60">{{ f.a }}</p>
          </div>
        </div>
      </div>
    </section>

    <Footer />
    <WhatsAppWidget @openChat="openChatModalWithProtection" />
    <ChatModal :isOpen="showChatModal" @close="showChatModal = false" />
  </div>
</template>
