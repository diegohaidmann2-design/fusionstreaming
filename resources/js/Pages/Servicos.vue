<script setup>
import { ref, defineProps } from 'vue';
import { Head, useForm } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import ChatModal from '@/Components/ChatModal.vue';
import WhatsAppWidget from '@/Components/WhatsAppWidget.vue';
import ResellerSuccessModal from '@/Components/ResellerSuccessModal.vue';
import { useCineEffects } from '@/Composables/useCineEffects';

const props = defineProps({
  seo: Object,
  csrfToken: String,
  user: Object,
  captcha: Object,
});

const { scrollProgress } = useCineEffects();

const showChatModal = ref(false);
const chatButtonClicked = ref(false);
const isRobotChecked = ref(false);
const showSuccessModal = ref(false);

const currentCaptcha = ref(props.captcha || { question: '0 + 0 = ?', num1: 0, num2: 0 });

const resellerForm = useForm({
  name: '',
  email: '',
  phone: '',
  experience_level: '',
  captcha_answer: '',
  robot_check: false
});

const experienceLevels = [
  { value: 'iniciante', label: 'Iniciante - Nunca trabalhei com IPTV' },
  { value: 'basico', label: 'Básico - Tenho conhecimento superficial' },
  { value: 'intermediario', label: 'Intermediário - Já vendi alguns produtos digitais' },
  { value: 'avancado', label: 'Avançado - Tenho experiência com IPTV' },
  { value: 'expert', label: 'Expert - Sou revendedor experiente' }
];

const creditTable = [
  { credits: '10', unit: 'R$ 12,00', total: 'R$ 120,00', resale: 'R$ 350,00', profit: 'R$ 230,00', roi: '191,7%', best: false },
  { credits: '20', unit: 'R$ 10,00', total: 'R$ 200,00', resale: 'R$ 700,00', profit: 'R$ 500,00', roi: '250,0%', best: false },
  { credits: '50', unit: 'R$ 9,00', total: 'R$ 450,00', resale: 'R$ 1.750,00', profit: 'R$ 1.300,00', roi: '288,9%', best: false },
  { credits: '100', unit: 'R$ 8,00', total: 'R$ 800,00', resale: 'R$ 3.500,00', profit: 'R$ 2.700,00', roi: '337,5%', best: false },
  { credits: '400', unit: 'R$ 7,00', total: 'R$ 2.800,00', resale: 'R$ 14.000,00', profit: 'R$ 11.200,00', roi: '400,0%', best: false },
  { credits: '1000', unit: 'R$ 6,00', total: 'R$ 6.000,00', resale: 'R$ 35.000,00', profit: 'R$ 29.000,00', roi: '483,3%', best: true }
];

const benefits = [
  { icon: 'fas fa-hand-holding-usd', title: 'Sem taxa de adesão ou mensalidade fixa', text: 'Comece seu negócio sem investimento inicial. Você só paga quando vende.' },
  { icon: 'fas fa-graduation-cap', title: 'Treinamento completo e suporte exclusivo', text: 'Nossa equipe te ensina tudo sobre IPTV e técnicas de vendas para garantir seu sucesso.' },
  { icon: 'fas fa-palette', title: 'Materiais de marketing prontos para usar', text: 'Receba logos, banners, vídeos e conteúdo personalizado para suas redes sociais.' },
  { icon: 'fas fa-desktop', title: 'Painel administrativo completo e intuitivo', text: 'Gerencie seus clientes, vendas e comissões através de uma plataforma moderna e fácil de usar.' }
];

const steps = [
  { n: '1', title: 'Cadastro', text: 'Preencha o formulário e nossa equipe fará a análise do seu perfil' },
  { n: '2', title: 'Treinamento', text: 'Participe do nosso treinamento completo sobre produtos e técnicas de venda' },
  { n: '3', title: 'Materiais', text: 'Receba acesso ao painel, materiais de marketing e suporte técnico' },
  { n: '4', title: 'Venda', text: 'Comece a vender e receba suas comissões semanalmente' }
];

const faqs = [
  { q: 'Preciso ter experiência prévia?', a: 'Não! Oferecemos treinamento completo desde o básico até técnicas avançadas de vendas.' },
  { q: 'Quanto posso ganhar?', a: 'Os ganhos variam conforme seu empenho. Nossos revendedores ganham entre R$ 2.000 e R$ 15.000 por mês.' },
  { q: 'Como recebo os pagamentos?', a: 'As comissões são pagas semanalmente via PIX, direto na sua conta bancária.' }
];

const generateNewCaptcha = async () => {
  try {
    const response = await fetch('/api/generate-captcha', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
      },
    });
    const data = await response.json();
    currentCaptcha.value = data;
    resellerForm.captcha_answer = '';
  } catch (error) {
    console.error('Erro ao gerar novo captcha:', error);
  }
};

const submitResellerForm = () => {
  if (!isRobotChecked.value) {
    alert('Por favor, marque a verificação anti-robô');
    return;
  }
  resellerForm.robot_check = isRobotChecked.value;
  resellerForm.post('/seja-revendedor', {
    preserveScroll: true,
    onSuccess: () => {
      resellerForm.reset();
      isRobotChecked.value = false;
      showSuccessModal.value = true;
    },
    onError: (errors) => {
      if (errors.captcha_answer) generateNewCaptcha();
    }
  });
};

const scrollToForm = () => {
  const el = document.getElementById('reseller-form');
  if (el) el.scrollIntoView({ behavior: 'smooth' });
};

const openChatModalWithProtection = () => {
  if (chatButtonClicked.value) return;
  chatButtonClicked.value = true;
  showChatModal.value = true;
  setTimeout(() => {
    chatButtonClicked.value = false;
  }, 3000);
};
</script>

<template>
  <div class="cine-page font-inter" data-testid="servicos-page">
    <Head>
      <title>{{ seo?.title || 'Seja um Revendedor - Fusion Streaming | Oportunidade de Negócio IPTV' }}</title>
      <meta name="description" :content="seo?.description || 'Torne-se um revendedor oficial da Fusion Streaming. Sem taxa de adesão, treinamento completo e suporte exclusivo.'" />
      <meta name="keywords" :content="seo?.keywords || 'revendedor iptv, revenda streaming, negócio iptv, parceiro fusion streaming'" />
      <link rel="canonical" :href="seo?.canonical || '/servicos'" />
    </Head>

    <div class="cine-scroll-progress" :style="{ width: scrollProgress + '%' }"></div>
    <div class="film-grain"></div>

    <Header />

    <!-- Hero -->
    <section class="cine-hero relative pt-36 pb-24 overflow-hidden">
      <div class="cine-hero-bg cine-parallax absolute inset-0">
        <img src="/images/fusioniptv-hero.jpg" alt="Seja um Revendedor Fusion Streaming" class="w-full h-full object-cover object-center" />
      </div>
      <div class="cine-grad-bottom absolute inset-0"></div>
      <div class="cine-vignette absolute inset-0"></div>
      <div class="cine-orb" style="top: 30%; left: 70%; transform: translate(-50%,-50%);"></div>

      <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-6 max-w-4xl mx-auto">
          <span class="cine-badge reveal reveal-up"><i class="fas fa-rocket"></i> OPORTUNIDADE DE NEGÓCIO</span>
          <h1 class="cine-title text-4xl sm:text-5xl lg:text-7xl font-extrabold reveal reveal-up">
            <span class="gradient-text">Seja um Revendedor</span><br />Fusion Streaming
          </h1>
          <p class="text-lg sm:text-2xl text-white/70 max-w-3xl mx-auto leading-relaxed reveal reveal-up">
            Transforme sua paixão por entretenimento em uma oportunidade de negócio lucrativa no mercado de streaming premium.
          </p>
          <div class="flex flex-wrap justify-center gap-3 mt-8 reveal reveal-up">
            <span class="cine-badge"><i class="fas fa-hand-holding-usd"></i> Sem Taxa de Adesão</span>
            <span class="cine-badge--ghost cine-badge"><i class="fas fa-book"></i> Treinamento Completo</span>
            <span class="cine-badge"><i class="fas fa-star"></i> Suporte Exclusivo</span>
          </div>
          <div class="reveal reveal-up pt-4">
            <button @click="scrollToForm" class="glow-btn cine-btn-primary px-8 py-4 rounded-lg font-semibold" data-testid="hero-cta">
              <i class="fas fa-paper-plane mr-2"></i> Quero ser revendedor
            </button>
          </div>
        </div>
      </div>
    </section>

    <!-- Credit Table -->
    <section class="py-24 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">
            <span class="gradient-text">Tabela de Créditos</span> e Lucros
          </h2>
          <p class="text-xl text-white/60 max-w-3xl mx-auto reveal reveal-up">
            Confira nossos pacotes de créditos e veja o potencial de lucro do seu negócio.
          </p>
        </div>

        <!-- Desktop Table -->
        <div class="hidden lg:block overflow-x-auto rounded-2xl reveal reveal-zoom">
          <table class="w-full cine-card rounded-2xl overflow-hidden">
            <thead>
              <tr class="bg-gradient-to-r from-red-700 to-red-600">
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Créditos</th>
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Valor / Unidade</th>
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Total de Compra</th>
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Revenda (R$35/un)</th>
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Lucro Total</th>
                <th class="px-6 py-4 text-left text-white font-bold text-lg">Retorno</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-white/10">
              <tr v-for="(row, i) in creditTable" :key="i" :class="['transition-colors hover:bg-white/5', row.best ? 'bg-red-900/20 border-t-2 border-red-500' : '']">
                <td class="px-6 py-4 font-bold" :class="row.best ? 'text-white text-xl' : 'text-white text-lg'">
                  {{ row.credits }} <i v-if="row.best" class="fas fa-fire text-red-500 ml-1"></i>
                </td>
                <td class="px-6 py-4 text-white/70">{{ row.unit }}</td>
                <td class="px-6 py-4 text-white/70">{{ row.total }}</td>
                <td class="px-6 py-4 text-white font-semibold">{{ row.resale }}</td>
                <td class="px-6 py-4 font-bold" :class="row.best ? 'text-red-400 text-xl' : 'text-red-400 text-lg'">{{ row.profit }}</td>
                <td class="px-6 py-4">
                  <span :class="['px-3 py-1 rounded-full font-bold text-sm', row.best ? 'cine-badge--solid cine-badge' : 'cine-badge']">{{ row.roi }}</span>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Mobile Cards -->
        <div class="lg:hidden space-y-4 stagger">
          <div v-for="(row, i) in creditTable" :key="i" :class="['cine-card reveal reveal-up rounded-xl p-6', row.best ? 'border-red-500/60 plan-popular' : '']" :data-testid="`credit-card-${i}`">
            <div class="flex justify-between items-center mb-4">
              <div class="text-3xl font-bold text-white">{{ row.credits }} Créditos <i v-if="row.best" class="fas fa-fire text-red-500"></i></div>
              <div :class="['px-3 py-1 rounded-full font-bold text-sm', row.best ? 'cine-badge--solid cine-badge' : 'cine-badge']">{{ row.roi }}</div>
            </div>
            <div v-if="row.best" class="mb-3 cine-badge--solid cine-badge w-full justify-center text-sm">MELHOR CUSTO-BENEFÍCIO</div>
            <div class="space-y-3">
              <div class="flex justify-between"><span class="text-white/50">Valor / Unidade:</span><span class="text-white font-semibold">{{ row.unit }}</span></div>
              <div class="flex justify-between"><span class="text-white/50">Total de Compra:</span><span class="text-white font-semibold">{{ row.total }}</span></div>
              <div class="flex justify-between border-t border-white/10 pt-3"><span class="text-white/50">Valor de Revenda:</span><span class="text-white font-semibold">{{ row.resale }}</span></div>
              <div class="flex justify-between"><span class="text-white/50">Lucro Total:</span><span class="text-red-400 font-bold text-lg">{{ row.profit }}</span></div>
            </div>
          </div>
        </div>

        <!-- Info Box -->
        <div class="mt-12 cine-card rounded-xl p-6 border-red-500/20 reveal reveal-up">
          <div class="flex items-start space-x-4">
            <div class="icon-badge flex-shrink-0"><i class="fas fa-info-circle text-xl"></i></div>
            <div>
              <h3 class="text-white font-bold text-lg mb-2">Como funciona?</h3>
              <p class="text-white/70 leading-relaxed">
                Você compra créditos em pacotes com desconto progressivo e revende por <span class="text-red-400 font-bold">R$ 35,00 por unidade</span>.
                Quanto maior o pacote, maior seu desconto na compra e maior seu lucro total!
                <span class="text-white font-semibold">Pagamentos semanais via PIX.</span>
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Benefits + Form -->
    <section class="py-24 bg-[#050505]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid lg:grid-cols-2 gap-12 items-start">
          <!-- Benefits -->
          <div class="space-y-8">
            <div class="reveal reveal-left">
              <h2 class="cine-title text-3xl sm:text-4xl font-bold mb-6">Torne-se um Parceiro</h2>
              <p class="text-xl text-white/70">
                Pronto para dar o próximo passo? Preencha o formulário ao lado e nossa equipe entrará em contato para explicar todos os detalhes sobre como se tornar um revendedor de sucesso da Fusion Streaming.
              </p>
            </div>

            <div class="space-y-6 stagger">
              <div v-for="(b, i) in benefits" :key="i" class="flex items-start space-x-4 reveal reveal-left" :data-testid="`reseller-benefit-${i}`">
                <div class="icon-badge icon-badge--round flex-shrink-0"><i :class="b.icon"></i></div>
                <div>
                  <h3 class="text-xl font-semibold text-white mb-1">{{ b.title }}</h3>
                  <p class="text-white/60">{{ b.text }}</p>
                </div>
              </div>
            </div>

            <div class="grid grid-cols-2 gap-6 mt-12 pt-8 border-t border-white/10">
              <div class="text-center cine-card rounded-xl py-6 reveal reveal-zoom">
                <div class="text-3xl font-extrabold text-white price-glow mb-2">+500</div>
                <p class="text-white/60">Revendedores Ativos</p>
              </div>
              <div class="text-center cine-card rounded-xl py-6 reveal reveal-zoom">
                <div class="text-3xl font-extrabold text-white price-glow mb-2">40%</div>
                <p class="text-white/60">Comissão Média</p>
              </div>
            </div>
          </div>

          <!-- Form -->
          <div id="reseller-form" class="cine-card rounded-2xl p-8 lg:sticky lg:top-24 reveal reveal-right">
            <h3 class="text-2xl font-bold mb-6 text-center text-white">Quero ser revendedor</h3>

            <div v-if="$page.props.flash?.success" class="mb-6 p-4 cine-card rounded-lg border-red-500/40 text-white" data-testid="reseller-success">
              <i class="fas fa-check-circle mr-2 text-red-400"></i>{{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="mb-6 p-4 cine-card rounded-lg border-red-600/50 text-red-300" data-testid="reseller-error">
              <i class="fas fa-exclamation-circle mr-2"></i>{{ $page.props.flash.error }}
            </div>

            <form @submit.prevent="submitResellerForm" class="space-y-6" data-testid="reseller-form">
              <div>
                <label for="name" class="block text-white font-semibold mb-2">Nome completo</label>
                <input type="text" id="name" v-model="resellerForm.name" required class="cine-input" :class="{ 'is-invalid': resellerForm.errors.name }" placeholder="Seu nome completo" data-testid="reseller-name" />
                <div v-if="resellerForm.errors.name" class="text-red-400 text-sm mt-1">{{ resellerForm.errors.name }}</div>
              </div>
              <div>
                <label for="email" class="block text-white font-semibold mb-2">E-mail</label>
                <input type="email" id="email" v-model="resellerForm.email" required class="cine-input" :class="{ 'is-invalid': resellerForm.errors.email }" placeholder="seu@email.com" data-testid="reseller-email" />
                <div v-if="resellerForm.errors.email" class="text-red-400 text-sm mt-1">{{ resellerForm.errors.email }}</div>
              </div>
              <div>
                <label for="phone" class="block text-white font-semibold mb-2">WhatsApp</label>
                <input type="tel" id="phone" v-model="resellerForm.phone" required class="cine-input" :class="{ 'is-invalid': resellerForm.errors.phone }" placeholder="(00) 00000-0000" data-testid="reseller-phone" />
                <div v-if="resellerForm.errors.phone" class="text-red-400 text-sm mt-1">{{ resellerForm.errors.phone }}</div>
              </div>
              <div>
                <label for="experience" class="block text-white font-semibold mb-2">Nível de experiência com IPTV</label>
                <select id="experience" v-model="resellerForm.experience_level" required class="cine-input" :class="{ 'is-invalid': resellerForm.errors.experience_level }" data-testid="reseller-experience">
                  <option value="">Selecione seu nível</option>
                  <option v-for="level in experienceLevels" :key="level.value" :value="level.value">{{ level.label }}</option>
                </select>
                <div v-if="resellerForm.errors.experience_level" class="text-red-400 text-sm mt-1">{{ resellerForm.errors.experience_level }}</div>
              </div>

              <!-- Captcha -->
              <div class="cine-card rounded-lg p-4 border-red-500/20">
                <label class="block text-white font-semibold mb-3">
                  <i class="fas fa-shield-alt mr-2 text-red-400"></i>
                  Verificação Anti-Robô <span class="text-red-400">*</span>
                </label>
                <div class="flex items-center space-x-3">
                  <div class="bg-white/5 px-4 py-2 rounded-lg border border-white/15">
                    <span class="text-lg font-bold text-white">{{ currentCaptcha.question }}</span>
                  </div>
                  <input type="number" v-model="resellerForm.captcha_answer" required min="0" max="20" class="cine-input w-20 text-center" :class="{ 'is-invalid': resellerForm.errors.captcha_answer }" placeholder="?" data-testid="reseller-captcha" />
                  <button type="button" @click="generateNewCaptcha" class="cine-btn-ghost px-3 py-2 rounded-lg text-sm" title="Gerar nova operação" data-testid="reseller-captcha-refresh">
                    <i class="fas fa-sync-alt"></i>
                  </button>
                </div>
                <p class="text-sm text-white/45 mt-2">Resolva a operação matemática para confirmar que você não é um robô.</p>
                <div v-if="resellerForm.errors.captcha_answer" class="text-red-400 text-sm mt-2 flex items-center"><i class="fas fa-exclamation-triangle mr-1"></i>{{ resellerForm.errors.captcha_answer }}</div>
              </div>

              <div class="flex items-start space-x-3">
                <input type="checkbox" id="robot_check" v-model="isRobotChecked" required class="mt-1 w-4 h-4 accent-red-600" data-testid="reseller-robot-check" />
                <label for="robot_check" class="text-white/80 text-sm leading-tight">Marque a caixa acima para verificar que você não é um robô</label>
              </div>

              <button type="submit" :disabled="resellerForm.processing || !isRobotChecked" class="glow-btn cine-btn-primary w-full py-4 px-6 rounded-lg font-semibold disabled:opacity-50 disabled:cursor-not-allowed" data-testid="reseller-submit">
                <span v-if="resellerForm.processing"><i class="fas fa-spinner fa-spin mr-2"></i> Enviando...</span>
                <span v-else><i class="fas fa-paper-plane mr-2"></i> Quero ser revendedor</span>
              </button>

              <p class="text-xs text-white/45 text-center">Seus dados estão seguros e nunca serão compartilhados com terceiros.</p>
            </form>
          </div>
        </div>
      </div>
    </section>

    <!-- How it Works -->
    <section class="py-24 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Como Funciona a Parceria</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Processo simples em 4 etapas para começar seu negócio</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 stagger">
          <div v-for="(s, i) in steps" :key="i" class="step-card text-center reveal reveal-up" :data-testid="`step-${i}`">
            <div class="step-circle"><span class="text-2xl font-bold">{{ s.n }}</span></div>
            <h3 class="text-xl font-semibold text-white mb-3">{{ s.title }}</h3>
            <p class="text-white/60">{{ s.text }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ -->
    <section class="py-24 bg-[#050505]">
      <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="cine-title text-3xl sm:text-5xl font-bold mb-4 reveal reveal-up">Perguntas Frequentes</h2>
          <p class="text-xl text-white/60 reveal reveal-up">Tire suas dúvidas sobre a revenda</p>
        </div>
        <div class="space-y-4 stagger">
          <div v-for="(f, i) in faqs" :key="i" class="faq-item cine-card reveal reveal-up rounded-lg p-6" :data-testid="`reseller-faq-${i}`">
            <h3 class="text-white font-semibold text-lg mb-2">{{ f.q }}</h3>
            <p class="text-white/60">{{ f.a }}</p>
          </div>
        </div>
      </div>
    </section>

    <!-- CTA -->
    <section class="relative py-24 overflow-hidden bg-[#0a0a0c]">
      <div class="cine-orb" style="top: 50%; left: 50%; transform: translate(-50%,-50%); opacity:0.5;"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="cine-title text-3xl sm:text-5xl font-bold text-white mb-6 reveal reveal-up">Pronto para <span class="gradient-text">Começar?</span></h2>
        <p class="text-xl text-white/70 mb-10 reveal reveal-up">
          Não perca a oportunidade de fazer parte da revolução do streaming premium. Nossa equipe está pronta para te ajudar a construir um negócio de sucesso.
        </p>
        <button @click="scrollToForm" class="glow-btn cine-btn-primary px-8 py-4 rounded-lg font-semibold reveal reveal-up" data-testid="cta-bottom">
          <i class="fas fa-rocket mr-2"></i> Quero Ser Revendedor Agora
        </button>
      </div>
    </section>

    <Footer />
    <WhatsAppWidget @openChat="openChatModalWithProtection" />
    <ChatModal :isOpen="showChatModal" @close="showChatModal = false" />
    <ResellerSuccessModal v-if="showSuccessModal" :isOpen="showSuccessModal" @close="showSuccessModal = false" />
  </div>
</template>
