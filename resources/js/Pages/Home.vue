<script setup>
import { ref, defineProps, onMounted } from 'vue';
import { Head } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import WhatsAppWidget from '@/Components/WhatsAppWidget.vue';
import ChatModal from '@/Components/ChatModal.vue';
import axios from 'axios';

// Props para dados do Laravel
const props = defineProps({
  csrfToken: String,
  user: Object,
});

// Chat modal state
const showChatModal = ref(false);
const chatButtonClicked = ref(false);

// Function to open chat modal
const openChatModalWithProtection = () => {
  if (chatButtonClicked.value) {
    return;
  }
  
  chatButtonClicked.value = true;
  showChatModal.value = true;
  
  // Reset após 2 segundos para permitir fechar e reabrir
  setTimeout(() => {
    chatButtonClicked.value = false;
  }, 2000);
};

// Sticky CTA state
const showStickyCTA = ref(false);
// Scroll progress (0-100) para a barra no topo
const scrollProgress = ref(0);

// Conta animada (0 -> alvo) ao entrar na viewport
const animateCounter = (el) => {
  const target = parseInt(el.dataset.target || '0', 10);
  const group = el.dataset.group === 'true';
  const prefix = el.dataset.prefix || '';
  const suffix = el.dataset.suffix || '';
  const duration = 1800;
  const startTime = performance.now();
  const fmt = (n) => group ? n.toLocaleString('pt-BR') : String(n);
  const tick = (now) => {
    const p = Math.min((now - startTime) / duration, 1);
    const eased = 1 - Math.pow(1 - p, 3);
    el.textContent = prefix + fmt(Math.floor(eased * target)) + suffix;
    if (p < 1) requestAnimationFrame(tick);
    else el.textContent = prefix + fmt(target) + suffix;
  };
  requestAnimationFrame(tick);
};

// Scroll animations and sticky CTA
onMounted(() => {
  // Intersection Observer for scroll animations (reveals + contadores)
  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('animate-fadeInUp');
        entry.target.classList.add('is-visible');
        if (entry.target.classList.contains('counter')) {
          animateCounter(entry.target);
        }
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });

  document.querySelectorAll('.scroll-animate, .reveal, .counter').forEach(el => observer.observe(el));

  // Sticky CTA + barra de progresso de scroll
  const onScroll = () => {
    const st = window.scrollY || document.documentElement.scrollTop;
    showStickyCTA.value = st > 800;
    const h = document.documentElement.scrollHeight - window.innerHeight;
    scrollProgress.value = h > 0 ? (st / h) * 100 : 0;
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Parallax leve no fundo do hero
  const heroBg = document.querySelector('.hero-bg');
  if (heroBg) {
    window.addEventListener('scroll', () => {
      const offset = (window.scrollY || 0) * 0.25;
      heroBg.style.transform = 'translateY(' + offset + 'px)';
    }, { passive: true });
  }

  // Generate captcha on mount
  generateCaptcha();
});

// FAQ data
const faqs = ref([
  {
    question: 'O que é IPTV?',
    answer: 'IPTV (Internet Protocol Television) é uma tecnologia que permite a transmissão de conteúdo televisivo através da internet, oferecendo maior flexibilidade e variedade de canais em comparação com a TV a cabo tradicional.',
    isOpen: false
  },
  {
    question: 'Quais dispositivos são compatíveis?',
    answer: 'O Fusion Streaming é compatível com Smart TVs, Android, iOS, Windows, Mac, tablets e diversos outros dispositivos. Você pode assistir em qualquer lugar com internet.',
    isOpen: false
  },
  {
    question: 'Como funciona o teste grátis?',
    answer: 'Você recebe 6 horas de acesso gratuito para testar todos os recursos da plataforma. Basta preencher o formulário e receber suas credenciais de acesso.',
    isOpen: false
  },
  {
    question: 'Qual a velocidade de internet necessária?',
    answer: 'Para uma experiência ideal, recomendamos pelo menos 10 Mbps para Full HD e 25 Mbps para conteúdo 4K. Para canais em definição padrão, 5 Mbps são suficientes.',
    isOpen: false
  },
  {
    question: 'Posso cancelar a assinatura a qualquer momento?',
    answer: 'Sim! Não há fidelidade. Você pode cancelar sua assinatura a qualquer momento sem taxas adicionais ou multas contratuais.',
    isOpen: false
  }
]);

const toggleFaq = (index) => {
  faqs.value[index].isOpen = !faqs.value[index].isOpen;
};

// Test form reactive data and methods
const testForm = ref({
  name: '',
  phone: '',
  email: '',
  test_type: 'sem_adulto',
  captcha_token: '',
  captcha_answer: ''
});

const phoneError = ref('');
const currentCaptcha = ref({ question: '', token: '' });
const isRobotChecked = ref(false);

// Phone mask and validation
const formatPhoneNumber = (value) => {
  // Remove todos os caracteres não numéricos
  let phone = value.replace(/\D/g, '');
  
  // Aplica a máscara baseada no comprimento
  if (phone.length <= 2) {
    return `(${phone}`;
  } else if (phone.length <= 7) {
    return `(${phone.slice(0, 2)}) ${phone.slice(2)}`;
  } else if (phone.length <= 11) {
    return `(${phone.slice(0, 2)}) ${phone.slice(2, 7)}-${phone.slice(7)}`;
  } else {
    // Limita a 11 dígitos
    phone = phone.slice(0, 11);
    return `(${phone.slice(0, 2)}) ${phone.slice(2, 7)}-${phone.slice(7)}`;
  }
};

const validatePhoneNumber = (phone) => {
  // Remove formatação para validar apenas números
  const numbersOnly = phone.replace(/\D/g, '');
  
  // Validação super simples: apenas verificar se tem pelo menos 10 dígitos
  if (numbersOnly.length === 0) {
    return ''; // Sem erro se vazio
  }
  
  if (numbersOnly.length < 10) {
    return 'Número deve ter pelo menos 10 dígitos';
  }
  
  if (numbersOnly.length > 11) {
    return 'Número muito longo';
  }
  
  return ''; // Válido
};

const handlePhoneInput = (event) => {
  const input = event.target;
  const formatted = formatPhoneNumber(input.value);
  
  testForm.value.phone = formatted;
  phoneError.value = validatePhoneNumber(formatted);
  
  // Move cursor para o final se necessário
  setTimeout(() => {
    input.setSelectionRange(formatted.length, formatted.length);
  }, 0);
};

const testFormLoading = ref(false);
const testFormMessage = ref('');
const testFormSuccess = ref(false);
const testResult = ref(null);

// Gerar captcha
const generateCaptcha = async () => {
  try {
    const response = await axios.get('/generate-captcha');
    currentCaptcha.value = response.data;
    testForm.value.captcha_token = response.data.token;
    testForm.value.captcha_answer = '';
  } catch (error) {
    console.error('Erro ao gerar captcha:', error);
  }
};

const submitTestForm = async () => {
  if (testFormLoading.value) return;
  
  // Validar telefone antes de enviar
  phoneError.value = validatePhoneNumber(testForm.value.phone);
  if (phoneError.value) {
    return;
  }
  
  // Validar checkbox antirrobot
  if (!isRobotChecked.value) {
    testFormMessage.value = 'Por favor, marque a verificação anti-robô';
    return;
  }
  
  testFormLoading.value = true;
  testFormMessage.value = '';
  testFormSuccess.value = false;
  
  try {
    const response = await axios.post('/test-request', testForm.value, {
      headers: {
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content'),
        'Content-Type': 'application/json',
        'Accept': 'application/json'
      }
    });
    
    if (response.data.success) {
      testFormSuccess.value = true;
      testResult.value = response.data.data;
      testFormMessage.value = response.data.message;
      
      // Reset form
      testForm.value = {
        name: '',
        phone: '',
        email: '',
        test_type: 'sem_adulto',
        captcha_token: '',
        captcha_answer: ''
      };
      isRobotChecked.value = false;
      await generateCaptcha();
    } else {
      testFormMessage.value = response.data.message || 'Erro ao processar solicitação.';
    }
  } catch (error) {
    if (error.response?.data?.errors) {
      const errors = Object.values(error.response.data.errors).flat();
      testFormMessage.value = errors.join(' ');
    } else if (error.response?.data?.message) {
      testFormMessage.value = error.response.data.message;
    } else {
      testFormMessage.value = 'Erro ao processar solicitação. Tente novamente.';
    }
  } finally {
    testFormLoading.value = false;
  }
};

const copyToClipboard = (text) => {
  navigator.clipboard.writeText(text).then(() => {
    alert('Copiado para a área de transferência!');
  });
};

const shareOnWhatsApp = (message) => {
  const encodedMessage = encodeURIComponent(message);
  window.open(`https://wa.me/?text=${encodedMessage}`, '_blank');
};

const scrollToTestForm = () => {
  const element = document.getElementById('test-form-section');
  if (element) {
    element.scrollIntoView({ behavior: 'smooth' });
  }
};

const copyAllCredentials = () => {
  if (!testResult.value || !testResult.value.formatted_message) return;
  copyToClipboard(testResult.value.formatted_message);
};

const getWhatsAppMessage = () => {
  if (!testResult.value || !testResult.value.formatted_message) return '';
  return testResult.value.formatted_message;
};

const resetForm = () => {
  testFormSuccess.value = false;
  testFormMessage.value = '';
  testResult.value = null;
  phoneError.value = '';
  testForm.value = {
    name: '',
    phone: '',
    email: '',
    test_type: 'sem_adulto'
  };
};

// Detecta âncoras na URL quando a página carrega
onMounted(async () => {
  // Gerar captcha inicial
  await generateCaptcha();
  
  const hash = window.location.hash;
  if (hash === '#test-form-section') {
    setTimeout(() => {
      const element = document.getElementById('test-form-section');
      if (element) {
        element.scrollIntoView({ behavior: 'smooth' });
      }
    }, 100); // Pequeno delay para garantir que a página carregou
  }
});
</script>

<template>
  <div class="min-h-screen bg-black text-white font-inter overflow-x-hidden">
    <!-- SEO Header -->
    <Head>
      <title>Melhor IPTV Brasil 2026 | Fusion Streaming - Teste Grátis 6h | +1700 Canais Full HD</title>
      <meta name="description" content="🏆 Melhor IPTV Brasil 2026! Teste Grátis 6 horas sem cartão. +1700 canais Full HD/4K, +100.000 filmes e séries, canais PPV Premium (Premiere, DAZN, UFC). IPTV estável sem travar a partir de R$29,99. IPTV Smarters Pro. Suporte 24h. Assine agora!" />
      <meta name="keywords" content="iptv brasil 2026, melhor iptv 2026, melhor iptv do brasil, iptv teste gratis, teste iptv gratis 6 horas, iptv premium, iptv barato, iptv confiavel, iptv estavel, iptv sem travar, iptv 4k, iptv full hd, iptv para smart tv, iptv smarters pro, fusion streaming, assinar iptv, canais ao vivo, filmes online, series online, canais ppv, premiere iptv, sportv iptv, dazn iptv, ufc iptv, caze tv, nosso futebol, lista m3u, iptv player, app iptv, canais premium, iptv atualizado, iptv brasil barato, tv online brasil, streaming canais brasil, iptv sem delay, iptv profissional, iptv qualidade, canais gratis, iptv para tv box, iptv android, iptv firestick" />
      <meta name="author" content="Fusion Streaming" />
      <meta name="robots" content="index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1" />
      <link rel="canonical" href="https://mysql-config-1.preview.emergentagent.com/" />

      <!-- Open Graph / Facebook -->
      <meta property="og:type" content="website" />
      <meta property="og:url" content="https://mysql-config-1.preview.emergentagent.com/" />
      <meta property="og:title" content="Melhor IPTV Brasil 2026 | Fusion Streaming - Teste Grátis 6h" />
      <meta property="og:description" content="🏆 Melhor IPTV Brasil 2026! +1700 canais Full HD/4K, +100.000 filmes e séries. Teste Grátis 6 horas. IPTV estável sem travar a partir de R$29,99" />
      <meta property="og:image" content="https://mysql-config-1.preview.emergentagent.com/images/fusioniptv-hero.jpg" />
      <meta property="og:site_name" content="Fusion Streaming IPTV Brasil" />
      <meta property="og:locale" content="pt_BR" />

      <!-- Twitter Card -->
      <meta name="twitter:card" content="summary_large_image" />
      <meta name="twitter:url" content="https://mysql-config-1.preview.emergentagent.com/" />
      <meta name="twitter:title" content="Melhor IPTV Brasil 2026 | Fusion Streaming - Teste Grátis 6h" />
      <meta name="twitter:description" content="🏆 Melhor IPTV Brasil 2026! +1700 canais Full HD/4K, +100.000 filmes e séries. Teste Grátis 6 horas. IPTV estável sem travar" />
      <meta name="twitter:image" content="https://mysql-config-1.preview.emergentagent.com/images/fusioniptv-hero.jpg" />

      <!-- Additional SEO -->
      <meta name="geo.region" content="BR" />
      <meta name="geo.placename" content="Brasil" />
      <meta name="language" content="Portuguese" />
      <meta name="distribution" content="global" />
      <meta name="rating" content="general" />
    </Head>

    <!-- Header Component -->
    <Header />

    <!-- Barra de progresso de scroll (topo) -->
    <div class="scroll-progress" :style="{ width: scrollProgress + '%' }"></div>

    <!-- Film grain cinematográfico -->
    <div class="film-grain" aria-hidden="true"></div>

    <!-- Schema.org JSON-LD Structured Data -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "Fusion Streaming",
      "alternateName": "Fusion Streaming IPTV Brasil",
      "url": "https://mysql-config-1.preview.emergentagent.com",
      "logo": "https://mysql-config-1.preview.emergentagent.com/images/fusioniptv-hero.jpg",
      "description": "Melhor IPTV Brasil 2026 com mais de 1700 canais Full HD/4K, filmes e séries ilimitados. Teste grátis 6 horas.",
      "sameAs": [
        "https://www.facebook.com/fusionstreaming",
        "https://www.instagram.com/fusionstreaming"
      ],
      "contactPoint": {
        "@type": "ContactPoint",
        "telephone": "+55-27-98107-9924",
        "contactType": "customer support",
        "areaServed": "BR",
        "availableLanguage": "Portuguese"
      }
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Product",
      "name": "Fusion Streaming IPTV Premium",
      "description": "IPTV Brasil com +1700 canais Full HD/4K, +100.000 filmes e séries, canais PPV Premium, teste grátis 6 horas",
      "brand": { "@type": "Brand", "name": "Fusion Streaming" },
      "offers": [
        { "@type": "Offer", "name": "Plano 1 Tela - Sem Adulto", "price": "29.99", "priceCurrency": "BRL", "availability": "https://schema.org/InStock", "url": "https://mysql-config-1.preview.emergentagent.com/planos", "priceValidUntil": "2026-12-31", "description": "+1700 canais FullHD, +80.000 filmes e séries, 1 tela simultânea" },
        { "@type": "Offer", "name": "Plano 2 Telas - Com Adulto", "price": "35.00", "priceCurrency": "BRL", "availability": "https://schema.org/InStock", "url": "https://mysql-config-1.preview.emergentagent.com/planos", "priceValidUntil": "2026-12-31", "description": "+1700 canais Full HD, +100.000 filmes e séries, 2 telas simultâneas, canais PPV Premium" },
        { "@type": "Offer", "name": "Plano Anual 2 Telas - Com Adulto", "price": "335.99", "priceCurrency": "BRL", "availability": "https://schema.org/InStock", "url": "https://mysql-config-1.preview.emergentagent.com/planos", "priceValidUntil": "2026-12-31", "description": "Plano anual com +1700 canais Full HD, +100.000 filmes e séries, 2 telas simultâneas" }
      ],
      "aggregateRating": { "@type": "AggregateRating", "ratingValue": "4.8", "reviewCount": "1247", "bestRating": "5", "worstRating": "1" }
    }
    </script>

    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "FAQPage",
      "mainEntity": [
        { "@type": "Question", "name": "O que é IPTV?", "acceptedAnswer": { "@type": "Answer", "text": "IPTV (Internet Protocol Television) é uma tecnologia que permite a transmissão de conteúdo televisivo através da internet, oferecendo maior flexibilidade e variedade de canais em comparação com a TV a cabo tradicional." } },
        { "@type": "Question", "name": "Qual o melhor IPTV Brasil 2026?", "acceptedAnswer": { "@type": "Answer", "text": "O Fusion Streaming é considerado o melhor IPTV Brasil 2026, oferecendo +1700 canais Full HD/4K, +100.000 filmes e séries, canais PPV Premium, teste grátis de 6 horas, IPTV estável sem travar e suporte 24h." } },
        { "@type": "Question", "name": "Como funciona o teste grátis do IPTV?", "acceptedAnswer": { "@type": "Answer", "text": "Você recebe 6 horas de acesso gratuito para testar todos os recursos da plataforma Fusion Streaming. Basta preencher o formulário e receber suas credenciais de acesso imediatamente." } },
        { "@type": "Question", "name": "Quais dispositivos são compatíveis com IPTV?", "acceptedAnswer": { "@type": "Answer", "text": "O Fusion Streaming é compatível com Smart TVs (LG, Samsung, Sony), Android, iOS, Windows, Mac, Fire TV Stick, TV Box, tablets e diversos outros dispositivos. Funciona com IPTV Smarters Pro." } },
        { "@type": "Question", "name": "Qual a velocidade de internet necessária para IPTV?", "acceptedAnswer": { "@type": "Answer", "text": "Para uma experiência ideal, recomendamos pelo menos 10 Mbps para Full HD e 25 Mbps para conteúdo 4K. Para canais em definição padrão, 5 Mbps são suficientes." } }
      ]
    }
    </script>

    <!-- WhatsApp Widget -->
    <WhatsAppWidget @openChat="openChatModalWithProtection" />

    <!-- ===================== HERO CINEMATOGRÁFICO ===================== -->
    <section class="hero-cine relative min-h-screen flex items-center overflow-hidden pt-24 pb-16">
      <!-- Backdrop image with parallax -->
      <div class="absolute inset-0 hero-bg">
        <img
          src="/images/fusioniptv-hero.jpg"
          alt="Fusion Streaming - IPTV Brasil Premium com mais de 1700 canais ao vivo, filmes, séries e conteúdo PPV em alta qualidade"
          class="w-full h-full object-cover object-center"
        />
      </div>
      <!-- Cinematic overlays -->
      <div class="absolute inset-0 hero-grad-left z-[2]"></div>
      <div class="absolute inset-0 hero-grad-bottom z-[2]"></div>
      <div class="absolute inset-0 hero-vignette z-[2]"></div>
      <!-- Pulsing red orb -->
      <div class="red-orb z-[1]"></div>
      <!-- Floating particles -->
      <div class="particles z-[2]">
        <span v-for="n in 18" :key="'p'+n" class="particle"></span>
      </div>

      <!-- Diagonal brand marquee strip (estilo faixa de ícones) -->
      <div class="hero-strip z-[3]">
        <div class="marquee-track">
          <span v-for="(b, i) in 2" :key="'strip'+i" class="marquee-group">
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">NETFLIX</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">DISNEY+</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">HBO MAX</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">PRIME VIDEO</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">DAZN</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">UFC</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">PREMIERE</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">SPORTV</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">PARAMOUNT+</span>
            <span class="strip-badge"><i class="fas fa-play"></i></span>
            <span class="strip-text">TELECINE</span>
          </span>
        </div>
      </div>

      <!-- Hero Content -->
      <div class="relative z-[5] w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl">
          <!-- Urgency badge -->
          <div class="hero-anim hero-anim-1 inline-flex items-center gap-2 mb-6 px-4 py-2 rounded-full bg-gradient-to-r from-red-600/20 to-red-700/20 border border-red-500/50 backdrop-blur-sm pulse-soft">
            <i class="fas fa-fire text-red-500"></i>
            <span class="text-red-300 font-bold text-sm sm:text-base">Últimas 15 vagas para teste grátis hoje!</span>
          </div>

          <!-- Kinetic giant title -->
          <h1 class="hero-title font-black leading-[0.9] tracking-tight mb-6">
            <span class="hero-line hero-anim hero-anim-2 block text-3xl sm:text-5xl lg:text-6xl text-white">Melhor IPTV Brasil <span class="text-red-500">2026</span></span>
            <span class="hero-line hero-anim hero-anim-3 block gradient-text text-5xl sm:text-7xl lg:text-8xl mt-2">FUSION STREAMING</span>
          </h1>

          <p class="hero-anim hero-anim-4 text-lg sm:text-xl lg:text-2xl text-gray-300 leading-relaxed mb-6 max-w-2xl">
            IPTV Premium com <span class="text-white font-semibold">+1700 Canais Full HD/4K</span> | Teste Grátis 6 Horas
          </p>

          <!-- Price + rating row -->
          <div class="hero-anim hero-anim-5 flex flex-wrap items-end gap-x-6 gap-y-3 mb-6">
            <div>
              <div class="text-base sm:text-lg text-gray-300 font-semibold"><span class="text-red-500">+1700 canais</span> a partir de</div>
              <div class="price-glow text-4xl sm:text-5xl lg:text-6xl font-black text-red-500">R$29,99 <span class="text-base sm:text-xl text-gray-400 font-bold">/mês</span></div>
            </div>
            <div class="flex items-center gap-2 pb-2">
              <div class="flex text-yellow-400 text-lg">
                <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
              </div>
              <span class="text-gray-300 font-semibold text-sm sm:text-base">4.8/5 - 2.500+ avaliações</span>
            </div>
          </div>

          <!-- CTAs -->
          <div class="hero-anim hero-anim-6 flex flex-col sm:flex-row gap-3 sm:gap-4 mb-5 max-w-xl">
            <button @click="scrollToTestForm" class="glow-btn group bg-red-600 hover:bg-red-500 text-white px-7 py-4 text-base sm:text-lg font-bold rounded-xl flex items-center justify-center gap-2 cursor-pointer">
              <i class="fas fa-play-circle text-xl group-hover:scale-110 transition-transform"></i>
              Teste Grátis 6 Horas
            </button>
            <button @click="openChatModalWithProtection" class="border-2 border-green-500 text-green-400 hover:bg-green-500 hover:text-white px-7 py-4 text-base sm:text-lg font-bold rounded-xl flex items-center justify-center gap-2 cursor-pointer transition-all duration-300">
              <i class="fab fa-whatsapp text-xl"></i>
              Falar no WhatsApp
            </button>
          </div>
          <p class="hero-anim hero-anim-6 text-gray-400 text-sm mb-8">
            ✓ Sem cartão de crédito &nbsp; ✓ Ativação imediata &nbsp; ✓ Suporte incluído
          </p>

          <!-- Feature premium cards -->
          <div class="hero-anim hero-anim-6 grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4 max-w-4xl" data-testid="hero-feature-cards">
            <div class="feature-card group" data-testid="feature-card-fullhd">
              <div class="feature-card-icon">
                <i class="fas fa-tv"></i>
              </div>
              <h3 class="feature-card-title">Canais FullHD &amp; 4K</h3>
              <p class="feature-card-desc">Qualidade cinema em qualquer dispositivo</p>
              <span class="feature-card-tag">+1700 canais</span>
            </div>
            <div class="feature-card group" data-testid="feature-card-vod">
              <div class="feature-card-icon">
                <i class="fas fa-film"></i>
              </div>
              <h3 class="feature-card-title">Filmes &amp; Séries</h3>
              <p class="feature-card-desc">Catálogo gigante atualizado toda semana</p>
              <span class="feature-card-tag">+100 mil títulos</span>
            </div>
            <div class="feature-card group" data-testid="feature-card-ppv">
              <div class="feature-card-icon">
                <i class="fas fa-futbol"></i>
              </div>
              <h3 class="feature-card-title">PPV Premium</h3>
              <p class="feature-card-desc">DAZN, Caze TV, UFC, Nosso Futebol e mais</p>
              <span class="feature-card-tag">Exclusivos</span>
            </div>
            <div class="feature-card group" data-testid="feature-card-devices">
              <div class="feature-card-icon">
                <i class="fas fa-mobile-screen"></i>
              </div>
              <h3 class="feature-card-title">Multiplataforma</h3>
              <p class="feature-card-desc">Android, iOS, Smart TVs, Fire Stick e PC</p>
              <span class="feature-card-tag">Em todos</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== BRAND MARQUEE (provedores) ===================== -->
    <section class="brand-marquee-section py-8 bg-gradient-to-b from-black to-gray-950 border-y border-red-900/30">
      <p class="text-center text-gray-500 uppercase tracking-[0.3em] text-xs mb-5">Todo o conteúdo das maiores plataformas em um só lugar</p>
      <div class="marquee-mask">
        <div class="marquee-track marquee-slow">
          <span v-for="(g, i) in 2" :key="'bm'+i" class="marquee-group">
            <span class="brand-pill">NETFLIX</span>
            <span class="brand-pill">DISNEY+</span>
            <span class="brand-pill">HBO MAX</span>
            <span class="brand-pill">PRIME VIDEO</span>
            <span class="brand-pill">PARAMOUNT+</span>
            <span class="brand-pill">STAR+</span>
            <span class="brand-pill">APPLE TV+</span>
            <span class="brand-pill">GLOBOPLAY</span>
            <span class="brand-pill">DAZN</span>
            <span class="brand-pill">UFC</span>
            <span class="brand-pill">PREMIERE</span>
            <span class="brand-pill">SPORTV</span>
            <span class="brand-pill">ESPN</span>
            <span class="brand-pill">TELECINE</span>
          </span>
        </div>
      </div>
    </section>

    <!-- ===================== STATS + DIFERENCIAIS ===================== -->
    <section class="py-20 bg-gradient-to-b from-gray-950 to-gray-900 scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 sm:gap-8 mb-12 sm:mb-16">
          <div class="text-center stat-box">
            <div class="counter text-4xl sm:text-5xl lg:text-6xl font-black gradient-text mb-3 sm:mb-4" data-target="1700" data-prefix="+">+1700</div>
            <p class="text-lg sm:text-xl text-gray-300">Canais fechados</p>
          </div>
          <div class="text-center stat-box">
            <div class="counter text-4xl sm:text-5xl lg:text-6xl font-black gradient-text mb-3 sm:mb-4" data-target="100000" data-prefix="+" data-group="true">+100.000</div>
            <p class="text-lg sm:text-xl text-gray-300">Conteúdos liberados</p>
          </div>
          <div class="text-center stat-box sm:col-span-2 md:col-span-1">
            <div class="counter text-4xl sm:text-5xl lg:text-6xl font-black gradient-text mb-3 sm:mb-4" data-target="15" data-prefix="+">+15</div>
            <p class="text-lg sm:text-xl text-gray-300">Canais PPV Premium</p>
          </div>
        </div>

        <div class="text-center mb-12 sm:mb-16">
          <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl font-bold mb-3 sm:mb-4">Por que escolher a <span class="text-red-500">Fusion Streaming</span>?</h2>
          <p class="text-lg sm:text-xl text-gray-400">Recursos exclusivos para uma experiência única</p>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5 sm:gap-6">
          <div class="premium-card" data-testid="premium-card-stability">
            <div class="premium-card-icon"><i class="fas fa-server"></i></div>
            <h3 class="premium-card-title">Alta Estabilidade</h3>
            <p class="premium-card-desc">Servidores dedicados com 99,9% de uptime, sem travamentos nem buffering.</p>
            <span class="premium-card-tag">99,9% uptime</span>
          </div>
          <div class="premium-card" data-testid="premium-card-channels">
            <div class="premium-card-icon"><i class="fas fa-tv"></i></div>
            <h3 class="premium-card-title">+1700 Canais ao Vivo</h3>
            <p class="premium-card-desc">Canais nacionais e internacionais em FullHD e 4K, esportes, filmes, infantil e PPV.</p>
            <span class="premium-card-tag">FullHD &amp; 4K</span>
          </div>
          <div class="premium-card" data-testid="premium-card-support">
            <div class="premium-card-icon"><i class="fas fa-headset"></i></div>
            <h3 class="premium-card-title">Suporte 24/7</h3>
            <p class="premium-card-desc">Atendimento humano via WhatsApp todos os dias, com resposta em minutos.</p>
            <span class="premium-card-tag">WhatsApp</span>
          </div>
          <div class="premium-card" data-testid="premium-card-catalog">
            <div class="premium-card-icon"><i class="fas fa-film"></i></div>
            <h3 class="premium-card-title">Catálogo Gigante</h3>
            <p class="premium-card-desc">Filmes e séries on-demand atualizados diariamente — Netflix, Disney+, HBO Max e mais.</p>
            <span class="premium-card-tag">+100 mil títulos</span>
          </div>
          <div class="premium-card" data-testid="premium-card-devices">
            <div class="premium-card-icon"><i class="fas fa-mobile-screen"></i></div>
            <h3 class="premium-card-title">Multiplataforma</h3>
            <p class="premium-card-desc">Smart TV (Samsung, LG, Sony), Android, iOS, Fire Stick, TV Box, Windows e Mac.</p>
            <span class="premium-card-tag">Todos os devices</span>
          </div>
          <div class="premium-card" data-testid="premium-card-price">
            <div class="premium-card-icon"><i class="fas fa-tag"></i></div>
            <h3 class="premium-card-title">Preço Justo</h3>
            <p class="premium-card-desc">Planos a partir de R$ 29,99/mês com excelente custo-benefício e sem fidelidade.</p>
            <span class="premium-card-tag">A partir de R$ 29,99</span>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== DEPOIMENTOS ===================== -->
    <section class="py-20 bg-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Depoimentos</span> de Clientes</h2>
          <p class="text-xl text-gray-400">Veja o que nossos clientes estão dizendo</p>
          <div class="flex items-center justify-center gap-2 mt-4">
            <div class="flex text-yellow-400 text-xl">
              <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
            </div>
            <span class="text-gray-300 font-semibold">4.8/5 - Mais de 2.500 avaliações</span>
          </div>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
          <div class="cine-card p-6 rounded-2xl">
            <div class="flex mb-4 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            <p class="text-gray-300 mb-4 leading-relaxed">"Melhor IPTV que já contratei! Canais em Full HD, nunca trava e o suporte é excelente. Recomendo demais!"</p>
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center"><span class="text-white font-bold">JC</span></div>
              <div><p class="text-white font-semibold">João Carlos</p><p class="text-gray-400 text-sm">Cliente há 8 meses</p></div>
            </div>
          </div>
          <div class="cine-card p-6 rounded-2xl">
            <div class="flex mb-4 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            <p class="text-gray-300 mb-4 leading-relaxed">"Economia real! Cancelei Netflix, Prime e HBO. Agora tenho tudo em um só lugar pagando muito menos."</p>
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center"><span class="text-white font-bold">MS</span></div>
              <div><p class="text-white font-semibold">Maria Silva</p><p class="text-gray-400 text-sm">Cliente há 1 ano</p></div>
            </div>
          </div>
          <div class="cine-card p-6 rounded-2xl">
            <div class="flex mb-4 text-yellow-400"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div>
            <p class="text-gray-300 mb-4 leading-relaxed">"Os canais PPV de futebol são perfeitos! Assisto todos os jogos em qualidade excelente na minha Smart TV."</p>
            <div class="flex items-center gap-3">
              <div class="w-12 h-12 bg-red-600 rounded-full flex items-center justify-center"><span class="text-white font-bold">RS</span></div>
              <div><p class="text-white font-semibold">Roberto Santos</p><p class="text-gray-400 text-sm">Cliente há 6 meses</p></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== COMO FUNCIONA ===================== -->
    <section class="py-20 bg-gradient-to-b from-black to-gray-900 scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Como Funciona</span> o IPTV</h2>
          <p class="text-xl text-gray-400">Comece a assistir em 4 passos simples</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-5 sm:gap-6 stagger">
          <div class="premium-card premium-card-step reveal reveal-up" data-testid="step-card-1">
            <div class="premium-card-number">1</div>
            <h3 class="premium-card-title">Escolha o Plano</h3>
            <p class="premium-card-desc">Selecione o plano IPTV ideal. Opções a partir de R$ 29,99/mês com +1700 canais ao vivo.</p>
            <a href="/planos" class="premium-card-link" data-testid="step-link-planos">Ver planos <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <div class="premium-card premium-card-step reveal reveal-up" data-testid="step-card-2">
            <div class="premium-card-number">2</div>
            <h3 class="premium-card-title">Teste Grátis</h3>
            <p class="premium-card-desc">Receba 6 horas de teste IPTV grátis para experimentar canais, filmes e séries antes de assinar.</p>
            <button @click="scrollToTestForm" class="premium-card-link cursor-pointer" data-testid="step-btn-teste">Testar agora <i class="fas fa-arrow-right ml-1 text-xs"></i></button>
          </div>
          <div class="premium-card premium-card-step reveal reveal-up" data-testid="step-card-3">
            <div class="premium-card-number">3</div>
            <h3 class="premium-card-title">Instale o App</h3>
            <p class="premium-card-desc">Baixe o IPTV Smarters Pro na Smart TV, celular, tablet, TV Box, Fire Stick ou computador.</p>
            <a href="/servicos" class="premium-card-link" data-testid="step-link-app">Saiba mais <i class="fas fa-arrow-right ml-1 text-xs"></i></a>
          </div>
          <div class="premium-card premium-card-step reveal reveal-up" data-testid="step-card-4">
            <div class="premium-card-number">4</div>
            <h3 class="premium-card-title">Assista</h3>
            <p class="premium-card-desc">Insira suas credenciais e aproveite +1700 canais, filmes, séries e PPV em FullHD e 4K!</p>
            <button @click="scrollToTestForm" class="premium-card-link cursor-pointer" data-testid="step-btn-comecar">Começar <i class="fas fa-arrow-right ml-1 text-xs"></i></button>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== CANAIS DISPONÍVEIS ===================== -->
    <section class="py-20 bg-gray-900 scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Canais</span> Disponíveis</h2>
          <p class="text-xl text-gray-400">Mais de 1700 canais em diversas categorias</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4 sm:gap-5 stagger">
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-esportes">
            <div class="premium-card-icon-compact"><i class="fas fa-futbol"></i></div>
            <h3 class="premium-card-title-compact">Esportes</h3>
            <p class="premium-card-desc-compact">DAZN, Caze TV, UFC, Premiere, ESPN</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-filmes">
            <div class="premium-card-icon-compact"><i class="fas fa-film"></i></div>
            <h3 class="premium-card-title-compact">Filmes</h3>
            <p class="premium-card-desc-compact">HBO, TNT, Telecine, Universal</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-series">
            <div class="premium-card-icon-compact"><i class="fas fa-clapperboard"></i></div>
            <h3 class="premium-card-title-compact">Séries</h3>
            <p class="premium-card-desc-compact">Netflix, Prime, Disney+, Paramount</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-infantil">
            <div class="premium-card-icon-compact"><i class="fas fa-child"></i></div>
            <h3 class="premium-card-title-compact">Infantil</h3>
            <p class="premium-card-desc-compact">Disney, Cartoon, Nickelodeon</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-noticias">
            <div class="premium-card-icon-compact"><i class="fas fa-newspaper"></i></div>
            <h3 class="premium-card-title-compact">Notícias</h3>
            <p class="premium-card-desc-compact">Globo News, CNN, Band News</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="channel-card-musica">
            <div class="premium-card-icon-compact"><i class="fas fa-music"></i></div>
            <h3 class="premium-card-title-compact">Música</h3>
            <p class="premium-card-desc-compact">MTV, Music Box, Multishow</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== DISPOSITIVOS ===================== -->
    <section class="py-20 bg-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Dispositivos</span> Compatíveis</h2>
          <p class="text-xl text-gray-400">Assista onde e quando quiser</p>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5 stagger">
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-smarttv">
            <div class="premium-card-icon-compact"><i class="fas fa-tv"></i></div>
            <h3 class="premium-card-title-compact">Smart TV</h3>
            <p class="premium-card-desc-compact">Samsung, LG, Sony</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-android">
            <div class="premium-card-icon-compact"><i class="fab fa-android"></i></div>
            <h3 class="premium-card-title-compact">Android</h3>
            <p class="premium-card-desc-compact">Celulares e Tablets</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-ios">
            <div class="premium-card-icon-compact"><i class="fab fa-apple"></i></div>
            <h3 class="premium-card-title-compact">iOS</h3>
            <p class="premium-card-desc-compact">iPhone e iPad</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-pc">
            <div class="premium-card-icon-compact"><i class="fas fa-desktop"></i></div>
            <h3 class="premium-card-title-compact">Windows/Mac</h3>
            <p class="premium-card-desc-compact">Computadores</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-tvbox">
            <div class="premium-card-icon-compact"><i class="fas fa-box"></i></div>
            <h3 class="premium-card-title-compact">TV Box</h3>
            <p class="premium-card-desc-compact">Android Box</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-firestick">
            <div class="premium-card-icon-compact"><i class="fab fa-amazon"></i></div>
            <h3 class="premium-card-title-compact">Fire TV Stick</h3>
            <p class="premium-card-desc-compact">Amazon</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-tablet">
            <div class="premium-card-icon-compact"><i class="fas fa-tablet-screen-button"></i></div>
            <h3 class="premium-card-title-compact">Tablets</h3>
            <p class="premium-card-desc-compact">Todos os modelos</p>
          </div>
          <div class="premium-card premium-card-compact reveal reveal-up" data-testid="device-card-consoles">
            <div class="premium-card-icon-compact"><i class="fas fa-gamepad"></i></div>
            <h3 class="premium-card-title-compact">Consoles</h3>
            <p class="premium-card-desc-compact">PS4, PS5, Xbox</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== ECONOMIA REAL ===================== -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-6 text-white"><span class="text-red-500">Economia Real</span></h2>
          <h3 class="text-xl sm:text-2xl lg:text-3xl font-semibold text-gray-300 mb-8">Por que pagar várias assinaturas?</h3>
          <p class="text-lg sm:text-xl text-gray-400 max-w-4xl mx-auto leading-relaxed">Com o Fusion Streaming você tem acesso a todo conteúdo por uma fração do preço de múltiplas assinaturas</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-start">
          <div class="bg-gradient-to-br from-red-900/20 to-gray-800 rounded-2xl p-8 border border-red-500/30 h-full">
            <div class="text-center mb-8">
              <div class="w-48 h-56 mx-auto mb-6 rounded-xl overflow-hidden shadow-2xl border-4 border-red-500/50 hover:border-red-400 transition-all duration-300 transform hover:scale-105">
                <img src="/images/assinaturas.webp" alt="Homem estressado gerenciando múltiplas assinaturas de streaming - Netflix, Prime Video, Disney Plus, HBO Max custando mais de R$260 por mês" class="w-full h-full object-cover filter brightness-110 contrast-110">
              </div>
              <h3 class="text-2xl font-bold text-red-400 mb-2">Múltiplas Assinaturas</h3>
              <p class="text-gray-400">Homem estressado com múltiplas assinaturas</p>
            </div>
            <div class="space-y-4 mb-8">
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Custo total mensal de R$ 260,20 para todos os serviços populares</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Múltiplos aplicativos e senhas para gerenciar</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Conteúdo dividido entre diferentes plataformas</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Faturas constantes e datas de pagamento variadas</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Limitações de telas e dispositivos por assinatura</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-times text-red-500"></i><span class="text-gray-300">Custos aumentam à medida que você contrata mais serviços</span></div>
            </div>
            <div class="text-center bg-red-900/50 rounded-lg p-6"><p class="text-gray-300 mb-2">Custo anual aproximado:</p><div class="text-4xl font-bold text-red-400">R$ 3.122,40</div></div>
          </div>
          <div class="bg-gradient-to-br from-green-900/20 to-gray-800 rounded-2xl p-8 border border-green-500/30 h-full">
            <div class="text-center mb-8">
              <div class="w-48 h-48 mx-auto mb-6 rounded-xl overflow-hidden shadow-2xl border-4 border-green-500/50 hover:border-green-400 transition-all duration-300 transform hover:scale-105">
                <img src="/images/assinatuar-fusion.webp" alt="Cliente satisfeito assistindo Fusion Streaming IPTV Brasil em Smart TV com economia de 90% comparado a múltiplas assinaturas" class="w-full h-full object-cover filter brightness-110 contrast-110">
              </div>
              <h3 class="text-2xl font-bold text-green-400 mb-2">Fusion Streaming</h3>
              <div class="bg-green-600 text-white px-4 py-2 rounded-full inline-block text-sm font-semibold">Economia de 90%</div>
            </div>
            <div class="space-y-4 mb-8">
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Preço único mensal a partir de R$ 29,99</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Mais de 1700 canais em uma única plataforma</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Mais de 20.000 filmes e 10.000 séries de todas as plataformas</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Conteúdo da Netflix, Prime Video, Disney+, HBO, Paramount+ e mais</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Catálogo atualizado semanalmente com novos lançamentos</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Todo conteúdo integrado em um único aplicativo</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Compatível com todos os dispositivos (Smart TVs, celulares, tablets)</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Qualidade HD/4K em todos os canais disponíveis</span></div>
              <div class="flex items-center space-x-3"><i class="fas fa-check text-green-500"></i><span class="text-gray-300">Teste grátis de 6 horas sem compromisso</span></div>
            </div>
            <div class="text-center bg-green-900/50 rounded-lg p-6 mb-6"><p class="text-gray-300 mb-2">Custo anual aproximado:</p><div class="text-4xl font-bold text-green-400">R$ 359,88</div></div>
            <div class="text-center">
              <a href="#planos" class="glow-btn bg-red-600 hover:bg-red-500 text-white px-8 py-4 text-lg font-semibold rounded-xl inline-block"><i class="fas fa-piggy-bank mr-2"></i>Economize Agora Mesmo</a>
            </div>
          </div>
        </div>
        <div class="mt-16 text-center">
          <div class="savings-banner rounded-2xl p-8">
            <h3 class="text-2xl sm:text-3xl font-bold text-white mb-4">Você economiza mais de R$ 2.700 por ano!</h3>
            <p class="text-lg text-gray-100">Pare de pagar caro por múltiplas assinaturas. Tenha tudo em um só lugar com o Fusion Streaming.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== APLICATIVO ===================== -->
    <section id="app" class="py-20 bg-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-2xl sm:text-3xl lg:text-4xl font-bold mb-6">APLICATIVO FUSION STREAMING</h2>
          <h3 class="text-xl sm:text-2xl lg:text-3xl font-semibold text-red-500 mb-8">Seu Entretenimento em Qualquer Lugar</h3>
          <p class="text-lg sm:text-xl text-gray-300 max-w-4xl mx-auto leading-relaxed">Nosso aplicativo Fusion Streaming traz atualizações diárias de filmes recém lançados, além de canais infantis com cartoons e desenhos novos e antigos para toda a família.</p>
        </div>
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center mb-16">
          <div class="cine-card rounded-2xl p-8 text-center">
            <div class="rounded-3xl p-16 mb-6 mx-auto max-w-sm bg-cover bg-center bg-no-repeat" style="background-image: url('/images/fusion-app-bg.jpeg');">
              <h4 class="text-2xl font-bold text-white drop-shadow-lg">Aplicativo Fusion Streaming</h4>
            </div>
            <div class="bg-green-600 text-white px-6 py-3 rounded-lg inline-block"><i class="fab fa-google-play mr-2"></i>Disponível no Google</div>
          </div>
          <div class="space-y-8">
            <div class="flex items-center space-x-4"><div class="icon-badge w-16 h-16 rounded-xl"><i class="fas fa-mobile-alt text-2xl text-white"></i></div><div><h4 class="text-xl font-semibold mb-2">Interface Intuitiva</h4><p class="text-gray-400">Navegação simples e experiência imersiva.</p></div></div>
            <div class="flex items-center space-x-4"><div class="icon-badge w-16 h-16 rounded-xl"><i class="fas fa-tv text-2xl text-white"></i></div><div><h4 class="text-xl font-semibold mb-2">TV ao Vivo</h4><p class="text-gray-400">Mais de 1.700 canais ao vivo.</p></div></div>
            <div class="flex items-center space-x-4"><div class="icon-badge w-16 h-16 rounded-xl"><i class="fas fa-film text-2xl text-white"></i></div><div><h4 class="text-xl font-semibold mb-2">Filmes & Séries</h4><p class="text-gray-400">Catálogo atualizado diariamente.</p></div></div>
            <div class="flex items-center space-x-4"><div class="icon-badge w-16 h-16 rounded-xl"><i class="fas fa-star text-2xl text-white"></i></div><div><h4 class="text-xl font-semibold mb-2">Reality Shows</h4><p class="text-gray-400">BBB, A Fazenda e outras atrações.</p></div></div>
          </div>
        </div>
        <div class="cine-card rounded-2xl p-8 text-center">
          <h3 class="text-2xl sm:text-3xl font-bold mb-6">Baixe Agora o Fusion Streaming</h3>
          <p class="text-lg text-gray-300 mb-8 max-w-4xl mx-auto">Chega de ficar pagando mensalidade de vários serviços diferentes. Na Fusion tem tudo em só lugar! Com Fusion, o entretenimento anda ao seu lado. Seus programas favoritos estão sempre a um clique de distância!</p>
          <div class="mb-8">
            <h4 class="text-xl font-semibold mb-4">Compatível com:</h4>
            <div class="flex justify-center space-x-8 text-4xl">
              <div class="text-center"><i class="fab fa-android text-red-500"></i><p class="text-sm mt-2">Android</p></div>
              <div class="text-center"><i class="fas fa-tv text-white"></i><p class="text-sm mt-2">Smart TV</p></div>
            </div>
          </div>
          <a href="https://sites.google.com/view/app-store-fusion/store" target="_blank" class="glow-btn bg-red-600 hover:bg-red-500 text-white px-8 py-4 text-lg font-semibold rounded-xl inline-block"><i class="fas fa-download mr-2"></i>Baixar Aplicativo</a>
          <div class="mt-4 text-gray-300">Instale facilmente: baixe agora e siga o tutorial passo a passo</div>
        </div>
      </div>
    </section>

    <!-- ===================== PLANOS ===================== -->
    <section id="planos" class="py-20 bg-gradient-to-b from-black to-gray-900 scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Planos</span> e Preços</h2>
          <p class="text-xl text-gray-400">Escolha o plano ideal para você</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6 sm:gap-8">
          <div class="premium-card premium-card-plan reveal reveal-up" data-testid="plan-card-1tela">
            <span class="premium-card-badge premium-card-badge-green">Custo-Benefício</span>
            <div class="premium-card-plan-header">
              <h3 class="premium-card-plan-title">1 Tela — Sem Adulto</h3>
              <div class="premium-card-plan-price"><span class="premium-card-plan-currency">R$</span>29,99<span class="premium-card-plan-cycle">/mês</span></div>
            </div>
            <ul class="premium-card-plan-features">
              <li><i class="fas fa-check"></i> +1700 canais em FullHD</li>
              <li><i class="fas fa-check"></i> +80.000 filmes e séries</li>
              <li><i class="fas fa-check"></i> 1 tela simultânea</li>
              <li><i class="fas fa-check"></i> Suporte técnico 24h</li>
              <li><i class="fas fa-check"></i> App móvel incluído</li>
              <li><i class="fas fa-check"></i> Sem canais adultos</li>
            </ul>
            <a href="/planos" class="premium-card-plan-cta premium-card-plan-cta-ghost" data-testid="plan-cta-1tela">Ver Detalhes</a>
          </div>
          <div class="premium-card premium-card-plan premium-card-plan-popular reveal reveal-up" data-testid="plan-card-popular">
            <span class="premium-card-badge premium-card-badge-red">Mais Popular</span>
            <div class="premium-card-plan-header">
              <h3 class="premium-card-plan-title">2 Telas — Com Adulto</h3>
              <div class="premium-card-plan-price"><span class="premium-card-plan-currency">R$</span>35,00<span class="premium-card-plan-cycle">/mês</span></div>
            </div>
            <ul class="premium-card-plan-features">
              <li><i class="fas fa-check"></i> +1700 canais em Full HD</li>
              <li><i class="fas fa-check"></i> +100.000 filmes e séries</li>
              <li><i class="fas fa-check"></i> 2 telas simultâneas</li>
              <li><i class="fas fa-check"></i> Canais PPV Premium inclusos</li>
              <li><i class="fas fa-check"></i> DAZN, UFC, Caze TV</li>
              <li><i class="fas fa-check"></i> +120 canais adultos inclusos</li>
            </ul>
            <a href="/planos" class="premium-card-plan-cta premium-card-plan-cta-solid" data-testid="plan-cta-popular">Assinar Agora</a>
          </div>
          <div class="premium-card premium-card-plan reveal reveal-up" data-testid="plan-card-anual">
            <span class="premium-card-badge premium-card-badge-white">Anual</span>
            <div class="premium-card-plan-header">
              <h3 class="premium-card-plan-title">2 Telas — Com Adulto</h3>
              <div class="premium-card-plan-price"><span class="premium-card-plan-currency">R$</span>335,99<span class="premium-card-plan-cycle">/ano</span></div>
            </div>
            <ul class="premium-card-plan-features">
              <li><i class="fas fa-check"></i> +1700 canais em Full HD</li>
              <li><i class="fas fa-check"></i> +100.000 filmes e séries</li>
              <li><i class="fas fa-check"></i> 2 telas simultâneas</li>
              <li><i class="fas fa-check"></i> Todos os PPV Premium</li>
              <li><i class="fas fa-check"></i> Qualidade 1080p/4K</li>
              <li><i class="fas fa-check"></i> +120 canais adultos inclusos</li>
            </ul>
            <a href="/planos" class="premium-card-plan-cta premium-card-plan-cta-ghost" data-testid="plan-cta-anual">Ver Detalhes</a>
          </div>
        </div>
        <div class="text-center mt-12">
          <p class="text-gray-400 mb-4">Todos os planos incluem teste grátis de 6 horas</p>
          <a href="/planos" class="text-red-500 hover:text-red-400 font-semibold text-lg">Ver todos os planos e detalhes completos →</a>
        </div>
      </div>
    </section>

    <!-- ===================== COMPARATIVO ===================== -->
    <section class="py-20 bg-gray-900 scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Fusion Streaming</span> vs Outros Serviços</h2>
          <p class="text-xl text-gray-400">Veja porque somos a melhor escolha</p>
        </div>
        <div class="overflow-x-auto">
          <table class="w-full bg-gradient-to-br from-gray-800 to-gray-900 rounded-2xl overflow-hidden">
            <thead>
              <tr class="bg-gradient-to-r from-red-600 to-red-700">
                <th class="px-6 py-4 text-left text-white font-bold">Recurso</th>
                <th class="px-6 py-4 text-center text-white font-bold">Fusion Streaming</th>
                <th class="px-6 py-4 text-center text-white font-bold">TV a Cabo</th>
                <th class="px-6 py-4 text-center text-white font-bold">Outras Plataformas</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-700">
              <tr><td class="px-6 py-4 text-white font-semibold">Preço Mensal</td><td class="px-6 py-4 text-center text-green-400 font-bold">A partir de R$ 29,99</td><td class="px-6 py-4 text-center text-red-400">R$ 150+</td><td class="px-6 py-4 text-center text-yellow-400">R$ 260+</td></tr>
              <tr><td class="px-6 py-4 text-white font-semibold">Canais ao Vivo</td><td class="px-6 py-4 text-center text-green-400 font-bold">+1700</td><td class="px-6 py-4 text-center text-gray-400">~200</td><td class="px-6 py-4 text-center text-red-400">0</td></tr>
              <tr><td class="px-6 py-4 text-white font-semibold">Filmes e Séries</td><td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-500 text-2xl"></i></td><td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-red-500 text-2xl"></i></td><td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-500 text-2xl"></i></td></tr>
              <tr><td class="px-6 py-4 text-white font-semibold">Canais PPV</td><td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-500 text-2xl"></i></td><td class="px-6 py-4 text-center text-gray-400">Pago extra</td><td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-red-500 text-2xl"></i></td></tr>
              <tr><td class="px-6 py-4 text-white font-semibold">Teste Grátis</td><td class="px-6 py-4 text-center text-green-400 font-bold">6 horas</td><td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-red-500 text-2xl"></i></td><td class="px-6 py-4 text-center text-gray-400">7-30 dias</td></tr>
              <tr><td class="px-6 py-4 text-white font-semibold">Fidelidade</td><td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-500 text-2xl"></i><p class="text-green-400 text-sm">Sem fidelidade</p></td><td class="px-6 py-4 text-center"><i class="fas fa-times-circle text-red-500 text-2xl"></i><p class="text-red-400 text-sm">12 meses</p></td><td class="px-6 py-4 text-center"><i class="fas fa-check-circle text-green-500 text-2xl"></i><p class="text-green-400 text-sm">Sem fidelidade</p></td></tr>
            </tbody>
          </table>
        </div>
      </div>
    </section>

    <!-- ===================== GARANTIAS ===================== -->
    <section class="py-20 bg-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Garantias</span> e Segurança</h2>
          <p class="text-xl text-gray-400">Sua satisfação e segurança em primeiro lugar</p>
        </div>
        <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8 stagger">
          <div class="cine-card p-6 rounded-2xl text-center reveal reveal-up"><div class="icon-badge mx-auto w-16 h-16 rounded-full mb-4"><i class="fas fa-shield-alt text-3xl text-white"></i></div><h3 class="text-xl font-bold text-white mb-3">Satisfação Garantida</h3><p class="text-gray-400">Teste grátis de 6 horas para você conhecer nosso serviço</p></div>
          <div class="cine-card p-6 rounded-2xl text-center reveal reveal-up"><div class="icon-badge mx-auto w-16 h-16 rounded-full mb-4"><i class="fas fa-headset text-3xl text-white"></i></div><h3 class="text-xl font-bold text-white mb-3">Suporte 24/7</h3><p class="text-gray-400">Atendimento via WhatsApp todos os dias da semana</p></div>
          <div class="cine-card p-6 rounded-2xl text-center reveal reveal-up"><div class="icon-badge mx-auto w-16 h-16 rounded-full mb-4"><i class="fas fa-server text-3xl text-white"></i></div><h3 class="text-xl font-bold text-white mb-3">99.9% Uptime</h3><p class="text-gray-400">Servidores dedicados com alta estabilidade e disponibilidade</p></div>
          <div class="cine-card p-6 rounded-2xl text-center reveal reveal-up"><div class="icon-badge mx-auto w-16 h-16 rounded-full mb-4"><i class="fas fa-ban text-3xl text-white"></i></div><h3 class="text-xl font-bold text-white mb-3">Sem Fidelidade</h3><p class="text-gray-400">Cancele quando quiser sem multas ou taxas adicionais</p></div>
        </div>
        <div class="mt-16 bg-gradient-to-r from-gray-900 to-gray-950 border border-red-500/30 rounded-2xl p-8">
          <div class="grid md:grid-cols-2 gap-8 items-center">
            <div>
              <h3 class="text-2xl font-bold text-white mb-4"><i class="fas fa-lock text-red-500 mr-3"></i>Pagamento Seguro</h3>
              <p class="text-gray-300 leading-relaxed mb-4">Trabalhamos com métodos de pagamento seguros e confiáveis. Seus dados estão protegidos com criptografia de ponta.</p>
              <p class="text-gray-300 leading-relaxed">Aceitamos PIX, cartão de crédito e transferência bancária. Sem surpresas, sem cobranças ocultas.</p>
            </div>
            <div>
              <h3 class="text-2xl font-bold text-white mb-4"><i class="fas fa-user-shield text-red-500 mr-3"></i>Privacidade Garantida</h3>
              <p class="text-gray-300 leading-relaxed mb-4">Seus dados pessoais nunca serão compartilhados com terceiros. Cumprimos rigorosamente a LGPD.</p>
              <a href="/contato" class="text-red-500 hover:text-red-400 font-semibold">Ver Política de Privacidade →</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== TRUST BADGES ===================== -->
    <section class="py-12 bg-gradient-to-b from-black to-gray-900">
      <div class="max-w-7xl mx-auto px-6">
        <div class="flex flex-wrap justify-center items-center gap-6">
          <div class="flex items-center gap-3 bg-gradient-to-r from-gray-900 to-gray-950 border border-red-500/40 px-6 py-3 rounded-full"><i class="fas fa-check-circle text-red-500 text-2xl"></i><span class="text-white font-semibold">Pagamento Seguro</span></div>
          <div class="flex items-center gap-3 bg-gradient-to-r from-gray-900 to-gray-950 border border-red-500/40 px-6 py-3 rounded-full"><i class="fas fa-shield-alt text-red-500 text-2xl"></i><span class="text-white font-semibold">100% Seguro</span></div>
          <div class="flex items-center gap-3 bg-gradient-to-r from-gray-900 to-gray-950 border border-red-500/40 px-6 py-3 rounded-full"><i class="fas fa-star text-red-500 text-2xl"></i><span class="text-white font-semibold">4.8/5 Avaliação</span></div>
          <div class="flex items-center gap-3 bg-gradient-to-r from-gray-900 to-gray-950 border border-red-500/40 px-6 py-3 rounded-full"><i class="fas fa-users text-red-500 text-2xl"></i><span class="text-white font-semibold">+10.000 Clientes</span></div>
        </div>
      </div>
    </section>

    <!-- ===================== FORMULÁRIO DE TESTE ===================== -->
    <section id="test-form-section" class="py-20 bg-gradient-to-b from-black to-gray-900 relative overflow-hidden">
      <div class="red-orb-soft"></div>
      <div class="max-w-4xl mx-auto px-6 relative z-10">
        <div class="text-center mb-12">
          <h2 class="section-title text-3xl sm:text-4xl font-bold mb-4">Teste Grátis por 6 Horas</h2>
          <p class="text-xl text-gray-400">Experimente nossa plataforma sem compromisso</p>
        </div>

        <div v-if="!testFormSuccess" class="cine-card rounded-2xl p-4 sm:p-6 lg:p-8 border border-gray-700">
          <form @submit.prevent="submitTestForm" class="space-y-4 sm:space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
              <div>
                <label class="block text-white font-semibold mb-2 text-sm sm:text-base">Nome Completo</label>
                <input v-model="testForm.name" type="text" required class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:border-red-500 focus:outline-none text-sm sm:text-base" placeholder="Seu nome completo" />
              </div>
              <div>
                <label class="block text-white font-semibold mb-2 text-sm sm:text-base">WhatsApp</label>
                <input v-model="testForm.phone" @input="handlePhoneInput" type="tel" required maxlength="15" class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:border-red-500 focus:outline-none text-sm sm:text-base" :class="{ 'border-red-500 bg-red-900/20': phoneError }" placeholder="(XX) XXXXX-XXXX" />
                <div v-if="phoneError" class="mt-1 text-red-400 text-xs sm:text-sm">{{ phoneError }}</div>
              </div>
            </div>
            <div>
              <label class="block text-white font-semibold mb-2 text-sm sm:text-base">E-mail</label>
              <input v-model="testForm.email" type="email" required class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:border-red-500 focus:outline-none text-sm sm:text-base" placeholder="seu@email.com" />
            </div>
            <div>
              <label class="block text-white font-semibold mb-2 text-sm sm:text-base">Tipo de Teste</label>
              <select v-model="testForm.test_type" class="w-full px-3 sm:px-4 py-2 sm:py-3 bg-gray-700 border border-gray-600 rounded-lg text-white focus:border-red-500 focus:outline-none text-sm sm:text-base">
                <option value="sem_adulto">Sem Conteúdo Adulto</option>
                <option value="com_adulto">Com Conteúdo Adulto (+18)</option>
              </select>
            </div>
            <div>
              <label class="block text-white font-semibold mb-2 text-sm sm:text-base">Verificação de Segurança</label>
              <div class="flex items-center space-x-3 mb-3">
                <span class="text-lg font-mono bg-gray-700 px-3 py-2 rounded border border-gray-600 text-white">{{ currentCaptcha.question }}</span>
                <input v-model="testForm.captcha_answer" type="text" placeholder="Resposta" class="w-20 px-3 py-2 bg-gray-700 border border-gray-600 rounded-lg text-white placeholder-gray-400 focus:border-red-500 focus:outline-none text-sm sm:text-base" required>
                <button type="button" @click="generateCaptcha" class="text-red-400 hover:text-red-300 text-sm underline">Gerar novo</button>
              </div>
            </div>
            <div>
              <label class="flex items-center space-x-3 cursor-pointer">
                <input v-model="isRobotChecked" type="checkbox" class="w-4 h-4 text-red-600 bg-gray-700 border-gray-600 rounded focus:ring-red-500 focus:ring-2" required>
                <span class="text-sm sm:text-base text-white">Não sou um robô</span>
              </label>
            </div>
            <button type="submit" :disabled="testFormLoading" class="glow-btn w-full bg-red-600 hover:bg-red-500 text-white py-3 sm:py-4 px-4 sm:px-6 rounded-xl font-semibold disabled:opacity-50 disabled:cursor-not-allowed text-sm sm:text-base">
              <span v-if="testFormLoading"><i class="fas fa-spinner fa-spin mr-2"></i><span class="hidden sm:inline">Processando...</span><span class="sm:hidden">Processando...</span></span>
              <span v-else><i class="fas fa-rocket mr-2"></i><span class="hidden sm:inline">Solicitar Teste Grátis</span><span class="sm:hidden">Teste Grátis</span></span>
            </button>
            <div v-if="testFormMessage && !testFormSuccess" class="text-red-400 text-center text-sm sm:text-base">{{ testFormMessage }}</div>
          </form>
        </div>

        <div v-else class="bg-gradient-to-br from-green-800 to-green-900 rounded-2xl p-4 sm:p-6 lg:p-8 border border-green-600">
          <div class="text-center mb-4 sm:mb-6">
            <div class="w-12 h-12 sm:w-16 sm:h-16 bg-green-600 rounded-full flex items-center justify-center mx-auto mb-3 sm:mb-4"><i class="fas fa-check text-white text-lg sm:text-2xl"></i></div>
            <h3 class="text-xl sm:text-2xl font-bold text-white mb-2">Teste Liberado com Sucesso!</h3>
            <p class="text-green-200 text-sm sm:text-base">{{ testFormMessage }}</p>
          </div>
          <div v-if="testResult" class="bg-black/30 rounded-lg p-3 sm:p-4 lg:p-6">
            <div class="bg-gray-900 rounded-lg p-3 sm:p-4 lg:p-6 mb-4 sm:mb-6 border border-gray-700 overflow-hidden">
              <div class="overflow-x-auto"><pre class="text-white whitespace-pre-wrap text-xs sm:text-sm lg:text-base font-mono leading-relaxed min-w-0 break-words">{{ testResult.formatted_message }}</pre></div>
            </div>
            <div class="text-center space-y-3">
              <div class="flex flex-col sm:flex-row gap-2 sm:gap-3 justify-center max-w-md mx-auto">
                <button @click="copyToClipboard(testResult.formatted_message)" class="flex-1 sm:flex-none bg-gray-600 hover:bg-gray-700 text-white px-4 sm:px-6 py-3 rounded-lg transition-colors text-sm sm:text-base font-medium"><i class="fas fa-copy mr-2"></i><span class="hidden sm:inline">Copiar Tudo</span><span class="sm:hidden">Copiar</span></button>
                <button @click="shareOnWhatsApp(testResult.formatted_message)" class="flex-1 sm:flex-none bg-green-600 hover:bg-green-700 text-white px-4 sm:px-6 py-3 rounded-lg transition-colors text-sm sm:text-base font-medium"><i class="fab fa-whatsapp mr-2"></i><span class="hidden sm:inline">Compartilhar WhatsApp</span><span class="sm:hidden">WhatsApp</span></button>
              </div>
              <div class="bg-yellow-800/20 border border-yellow-600 rounded-lg p-3 sm:p-4 mt-4 sm:mt-6">
                <div class="flex items-start space-x-2 sm:space-x-3">
                  <i class="fas fa-info-circle text-yellow-400 mt-1 text-sm sm:text-base"></i>
                  <div class="text-left">
                    <h4 class="text-yellow-400 font-semibold text-sm sm:text-base mb-1">Informações Importantes:</h4>
                    <ul class="text-yellow-200 text-xs sm:text-sm space-y-1">
                      <li>• Seu teste é válido por 6 horas</li>
                      <li>• Guarde bem suas credenciais</li>
                      <li>• Em caso de dúvidas, contate o suporte via WhatsApp</li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="text-center mt-4 sm:mt-6">
            <button @click="resetForm" class="text-green-400 hover:text-green-300 underline text-sm sm:text-base">Solicitar Outro Teste</button>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== BLOG ===================== -->
    <section class="py-20 bg-gradient-to-b from-gray-900 to-black scroll-animate">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-16">
          <h2 class="section-title text-3xl sm:text-4xl lg:text-5xl font-bold mb-4"><span class="text-red-500">Blog</span> e Novidades</h2>
          <p class="text-xl text-gray-400">Fique por dentro das últimas notícias sobre IPTV</p>
        </div>
        <div class="grid md:grid-cols-3 gap-8 mb-12 stagger">
          <div class="cine-card rounded-2xl overflow-hidden reveal reveal-up">
            <div class="blog-thumb flex items-center justify-center"><i class="fas fa-newspaper text-6xl text-red-500"></i></div>
            <div class="p-6"><span class="text-red-500 text-sm font-semibold">GUIAS</span><h3 class="text-xl font-bold text-white mt-2 mb-3">Como Configurar IPTV Smarters Pro</h3><p class="text-gray-400 mb-4">Aprenda a configurar o aplicativo IPTV Smarters Pro em qualquer dispositivo com nosso guia completo passo a passo.</p><a href="/blog" class="text-red-500 hover:text-red-400 font-semibold">Ler mais →</a></div>
          </div>
          <div class="cine-card rounded-2xl overflow-hidden reveal reveal-up">
            <div class="blog-thumb flex items-center justify-center"><i class="fas fa-lightbulb text-6xl text-red-500"></i></div>
            <div class="p-6"><span class="text-red-500 text-sm font-bold tracking-widest">DICAS</span><h3 class="text-xl font-bold text-white mt-2 mb-3">Qual a Velocidade Ideal de Internet?</h3><p class="text-gray-400 mb-4">Descubra qual velocidade de internet você precisa para assistir IPTV em Full HD e 4K sem travamentos.</p><a href="/blog" class="text-red-500 hover:text-red-400 font-semibold">Ler mais →</a></div>
          </div>
          <div class="cine-card rounded-2xl overflow-hidden reveal reveal-up">
            <div class="blog-thumb flex items-center justify-center"><i class="fas fa-trophy text-6xl text-red-500"></i></div>
            <div class="p-6"><span class="text-red-500 text-sm font-bold tracking-widest">NOVIDADES</span><h3 class="text-xl font-bold text-white mt-2 mb-3">Novos Canais PPV Adicionados</h3><p class="text-gray-400 mb-4">Confira os novos canais PPV Premium que acabamos de adicionar ao nosso catálogo, incluindo esportes e filmes.</p><a href="/blog" class="text-red-500 hover:text-red-400 font-semibold">Ler mais →</a></div>
          </div>
        </div>
        <div class="text-center">
          <a href="/blog" class="inline-block bg-red-600 hover:bg-red-700 text-white px-8 py-4 rounded-lg font-semibold transition-colors"><i class="fas fa-blog mr-2"></i>Ver Todos os Artigos do Blog</a>
        </div>
      </div>
    </section>

    <!-- ===================== FAQ ===================== -->
    <section id="faq" class="py-20 bg-black scroll-animate">
      <div class="max-w-4xl mx-auto px-6">
        <div class="text-center mb-12">
          <h2 class="section-title text-3xl sm:text-4xl font-bold mb-4">Perguntas Frequentes</h2>
          <p class="text-xl text-gray-400">Esclarecemos as principais dúvidas</p>
        </div>
        <div class="space-y-4">
          <div v-for="(faq, index) in faqs" :key="index" class="faq-item bg-gradient-to-br from-gray-800 to-gray-900 rounded-lg border border-gray-700 overflow-hidden">
            <button @click="toggleFaq(index)" class="w-full px-6 py-4 text-left flex items-center justify-between hover:bg-gray-700/50 transition-colors">
              <span class="text-white font-semibold">{{ faq.question }}</span>
              <i :class="faq.isOpen ? 'fas fa-chevron-up' : 'fas fa-chevron-down'" class="text-red-500 transition-transform"></i>
            </button>
            <div v-if="faq.isOpen" class="px-6 pb-4"><p class="text-gray-400 leading-relaxed">{{ faq.answer }}</p></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ===================== STICKY CTA ===================== -->
    <Transition name="slide-up">
      <div v-if="showStickyCTA" class="fixed bottom-0 left-0 right-0 bg-gradient-to-r from-red-600 to-red-700 shadow-2xl z-40 border-t-4 border-red-500">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-col sm:flex-row items-center justify-between gap-4">
          <div class="text-center sm:text-left">
            <p class="text-white font-bold text-lg"><i class="fas fa-gift mr-2"></i>Comece agora com teste grátis de 6 horas!</p>
            <p class="text-gray-200 text-sm">Sem cartão de crédito • Ativação imediata</p>
          </div>
          <div class="flex gap-3">
            <button @click="scrollToTestForm" class="bg-white text-red-600 hover:bg-gray-100 px-6 py-3 rounded-lg font-semibold transition-all shadow-lg cursor-pointer">Testar Grátis</button>
            <button @click="openChatModalWithProtection" class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-lg cursor-pointer flex items-center gap-2"><i class="fab fa-whatsapp"></i>WhatsApp</button>
          </div>
        </div>
      </div>
    </Transition>

    <!-- ===================== TERMOS DE BUSCA (SEO) ===================== -->
    <section class="py-8 bg-black border-t border-gray-900">
      <div class="max-w-7xl mx-auto px-6">
        <div class="text-center mb-4"><h3 class="text-xs text-gray-600 uppercase tracking-wider mb-3">Termos de Busca</h3></div>
        <div class="text-center">
          <p class="text-[10px] leading-relaxed text-gray-700">iptv brasil 2026, melhor iptv 2026, melhor iptv do brasil, iptv teste gratis, teste iptv gratis 6 horas, iptv premium, iptv barato, iptv confiavel, iptv estavel, iptv sem travar, iptv 4k, iptv full hd, iptv para smart tv, iptv smarters pro, assinar iptv, canais ao vivo, filmes online, series online, canais ppv, premiere iptv, sportv iptv, dazn iptv, ufc iptv, caze tv, nosso futebol, lista m3u, iptv player, app iptv, canais premium, iptv atualizado, iptv brasil barato, tv online brasil, streaming canais brasil, iptv sem delay, iptv profissional, iptv qualidade, canais gratis, iptv para tv box, iptv android, iptv firestick, iptv brasil canais, iptv mensal, iptv anual, planos iptv, lista iptv gratis, iptv vs netflix, iptv vs tv a cabo, economizar com iptv, canais esportivos, canais adultos, iptv aprovado, fusion streaming</p>
        </div>
      </div>
    </section>

    <!-- Footer Component -->
    <Footer />

    <!-- Chat Modal -->
    <Teleport to="body">
      <ChatModal :isOpen="showChatModal" @close="showChatModal = false" />
    </Teleport>
  </div>
</template>

<style scoped>
/* ===== Base ===== */
.font-inter { font-family: 'Inter', system-ui, -apple-system, sans-serif; }

/* ===== HERO ===== */
.hero-cine { background: #050505; }
.hero-bg img { transform: scale(1.08); animation: heroZoom 18s ease-in-out infinite alternate; filter: brightness(0.55) contrast(1.05); }
@keyframes heroZoom { from { transform: scale(1.08); } to { transform: scale(1.18); } }

.hero-grad-left { background: linear-gradient(90deg, #050505 0%, rgba(5,5,5,0.85) 35%, rgba(5,5,5,0.4) 65%, rgba(5,5,5,0.2) 100%); }
.hero-grad-bottom { background: linear-gradient(180deg, rgba(5,5,5,0.6) 0%, transparent 30%, transparent 60%, #050505 100%); }
.hero-vignette { box-shadow: inset 0 0 220px 60px rgba(0,0,0,0.9); pointer-events: none; }

.red-orb {
  position: absolute; top: 42%; left: 58%;
  width: 620px; height: 620px; transform: translate(-50%,-50%);
  background: radial-gradient(circle, rgba(239,68,68,0.55) 0%, rgba(220,38,38,0.25) 35%, transparent 70%);
  filter: blur(20px); border-radius: 50%;
  animation: orbPulse 6s ease-in-out infinite;
}
@keyframes orbPulse { 0%,100% { opacity: 0.6; transform: translate(-50%,-50%) scale(1); } 50% { opacity: 1; transform: translate(-50%,-50%) scale(1.12); } }
@media (max-width: 768px){ .red-orb{ width: 380px; height: 380px; top: 35%; left: 75%; } }

.red-orb-soft {
  position: absolute; top: 0; right: -120px; width: 480px; height: 480px;
  background: radial-gradient(circle, rgba(239,68,68,0.18) 0%, transparent 70%);
  filter: blur(30px); border-radius: 50%; pointer-events: none;
}

/* Particles */
.particles { position: absolute; inset: 0; overflow: hidden; pointer-events: none; }
.particle { position: absolute; width: 4px; height: 4px; border-radius: 50%; background: rgba(239,68,68,0.7); box-shadow: 0 0 8px rgba(239,68,68,0.9); bottom: -10px; animation: floatUp linear infinite; }
.particle:nth-child(odd){ background: rgba(255,255,255,0.6); box-shadow: 0 0 6px rgba(255,255,255,0.7); }
.particle:nth-child(1){ left:5%; animation-duration: 14s; animation-delay: 0s; }
.particle:nth-child(2){ left:12%; animation-duration: 11s; animation-delay: 2s; }
.particle:nth-child(3){ left:20%; animation-duration: 16s; animation-delay: 1s; }
.particle:nth-child(4){ left:28%; animation-duration: 12s; animation-delay: 3s; }
.particle:nth-child(5){ left:35%; animation-duration: 15s; animation-delay: 0.5s; }
.particle:nth-child(6){ left:43%; animation-duration: 13s; animation-delay: 2.5s; }
.particle:nth-child(7){ left:50%; animation-duration: 17s; animation-delay: 1.5s; }
.particle:nth-child(8){ left:58%; animation-duration: 10s; animation-delay: 4s; }
.particle:nth-child(9){ left:65%; animation-duration: 14s; animation-delay: 0.8s; }
.particle:nth-child(10){ left:72%; animation-duration: 12s; animation-delay: 2.2s; }
.particle:nth-child(11){ left:80%; animation-duration: 16s; animation-delay: 1.2s; }
.particle:nth-child(12){ left:87%; animation-duration: 11s; animation-delay: 3.5s; }
.particle:nth-child(13){ left:93%; animation-duration: 15s; animation-delay: 0.3s; }
.particle:nth-child(14){ left:15%; animation-duration: 18s; animation-delay: 5s; }
.particle:nth-child(15){ left:40%; animation-duration: 13s; animation-delay: 4.5s; }
.particle:nth-child(16){ left:60%; animation-duration: 19s; animation-delay: 3.2s; }
.particle:nth-child(17){ left:78%; animation-duration: 14s; animation-delay: 5.5s; }
.particle:nth-child(18){ left:90%; animation-duration: 12s; animation-delay: 2.8s; }
@keyframes floatUp { 0% { transform: translateY(0) translateX(0); opacity: 0; } 10% { opacity: 1; } 90% { opacity: 0.8; } 100% { transform: translateY(-105vh) translateX(30px); opacity: 0; } }

/* Diagonal brand strip */
.hero-strip { position: absolute; top: 72%; left: -8%; width: 116%; transform: rotate(-6deg); background: linear-gradient(90deg, rgba(220,38,38,0.12), rgba(0,0,0,0.45), rgba(220,38,38,0.12)); border-top: 1px solid rgba(239,68,68,0.3); border-bottom: 1px solid rgba(239,68,68,0.3); padding: 12px 0; overflow: hidden; backdrop-filter: blur(2px); opacity: 0.55; }
.strip-badge { display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; margin: 0 14px; border-radius: 50%; background: radial-gradient(circle, #ef4444, #7f1d1d); color: #fff; font-size: 11px; box-shadow: 0 0 10px rgba(239,68,68,0.7); vertical-align: middle; }
.strip-text { color: rgba(255,255,255,0.7); font-weight: 800; letter-spacing: 0.12em; font-size: 13px; vertical-align: middle; }
@media (max-width: 768px){ .hero-strip{ top: 82%; } .strip-text{ font-size: 11px; } }

/* Marquee engine */
.marquee-track { display: inline-flex; white-space: nowrap; will-change: transform; animation: marquee 28s linear infinite; }
.marquee-slow { animation-duration: 40s; }
.marquee-group { display: inline-flex; align-items: center; }
@keyframes marquee { from { transform: translateX(0); } to { transform: translateX(-50%); } }
.marquee-mask { overflow: hidden; -webkit-mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); mask-image: linear-gradient(90deg, transparent, #000 8%, #000 92%, transparent); }
.brand-pill { display: inline-block; margin: 0 18px; font-weight: 800; letter-spacing: 0.14em; font-size: 18px; color: rgba(255,255,255,0.45); transition: color 0.3s, text-shadow 0.3s; }
.brand-pill:hover { color: #ef4444; text-shadow: 0 0 14px rgba(239,68,68,0.7); }

/* Gradient animated text */
.gradient-text { background: linear-gradient(100deg, #ffffff 0%, #ef4444 40%, #ff7a7a 55%, #ef4444 70%, #ffffff 100%); background-size: 250% auto; -webkit-background-clip: text; background-clip: text; -webkit-text-fill-color: transparent; color: transparent; animation: shineText 6s linear infinite; }
@keyframes shineText { to { background-position: 250% center; } }

/* Hero entrance animations */
.hero-anim { opacity: 0; transform: translateY(28px); animation: heroIn 0.9s cubic-bezier(0.22,1,0.36,1) forwards; }
.hero-anim-1 { animation-delay: 0.1s; }
.hero-anim-2 { animation-delay: 0.28s; }
.hero-anim-3 { animation-delay: 0.46s; }
.hero-anim-4 { animation-delay: 0.64s; }
.hero-anim-5 { animation-delay: 0.8s; }
.hero-anim-6 { animation-delay: 0.96s; }
@keyframes heroIn { to { opacity: 1; transform: translateY(0); } }

.price-glow { text-shadow: 0 0 30px rgba(239,68,68,0.55); }

/* Glass cards (legacy) */
.glass-card { background: rgba(17,17,20,0.55); border: 1px solid rgba(255,255,255,0.08); backdrop-filter: blur(8px); transition: transform 0.3s, border-color 0.3s, box-shadow 0.3s; }
.glass-card:hover { transform: translateY(-4px); border-color: rgba(239,68,68,0.5); box-shadow: 0 10px 30px rgba(239,68,68,0.18); }

/* ===== Premium Feature Cards ===== */
.feature-card {
  position: relative;
  background: linear-gradient(145deg, rgba(20,20,24,0.85) 0%, rgba(10,10,12,0.75) 100%);
  border: 1px solid rgba(239,68,68,0.18);
  border-radius: 16px;
  padding: 18px 16px;
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  transition: transform 0.35s cubic-bezier(.2,.8,.2,1), border-color 0.3s, box-shadow 0.3s, background 0.3s;
  overflow: hidden;
  text-align: left;
}
.feature-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(120% 80% at 0% 0%, rgba(239,68,68,0.18), transparent 55%);
  opacity: 0;
  transition: opacity 0.35s ease;
  pointer-events: none;
}
.feature-card:hover {
  transform: translateY(-6px);
  border-color: rgba(239,68,68,0.65);
  box-shadow: 0 18px 40px -10px rgba(239,68,68,0.35), 0 0 0 1px rgba(239,68,68,0.25) inset;
  background: linear-gradient(145deg, rgba(28,18,22,0.92) 0%, rgba(14,10,12,0.85) 100%);
}
.feature-card:hover::before { opacity: 1; }
.feature-card-icon {
  width: 42px; height: 42px;
  display: inline-flex; align-items: center; justify-content: center;
  border-radius: 12px;
  background: linear-gradient(135deg, #ef4444, #b91c1c);
  color: #fff;
  font-size: 18px;
  margin-bottom: 12px;
  box-shadow: 0 8px 22px -6px rgba(239,68,68,0.55);
  transition: transform 0.35s ease, box-shadow 0.35s ease;
}
.feature-card:hover .feature-card-icon {
  transform: scale(1.08) rotate(-4deg);
  box-shadow: 0 12px 28px -6px rgba(239,68,68,0.8);
}
.feature-card-title {
  color: #fff;
  font-weight: 700;
  font-size: 0.95rem;
  letter-spacing: -0.01em;
  margin-bottom: 4px;
  line-height: 1.25;
}
.feature-card-desc {
  color: rgba(220,220,225,0.78);
  font-size: 0.78rem;
  line-height: 1.45;
  margin-bottom: 10px;
}
.feature-card-tag {
  display: inline-block;
  font-size: 0.68rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  padding: 4px 9px;
  border-radius: 999px;
  color: #fecaca;
  background: rgba(239,68,68,0.12);
  border: 1px solid rgba(239,68,68,0.35);
}
@media (min-width: 640px) {
  .feature-card { padding: 22px 20px; border-radius: 18px; }
  .feature-card-title { font-size: 1.02rem; }
  .feature-card-desc { font-size: 0.85rem; }
  .feature-card-icon { width: 48px; height: 48px; font-size: 20px; }
}

/* ===== Premium Card (sections) — larger variant ===== */
.premium-card {
  position: relative;
  background: linear-gradient(160deg, rgba(22,22,26,0.92) 0%, rgba(12,10,14,0.88) 100%);
  border: 1px solid rgba(239,68,68,0.18);
  border-radius: 20px;
  padding: 28px 26px;
  backdrop-filter: blur(14px);
  -webkit-backdrop-filter: blur(14px);
  transition: transform 0.4s cubic-bezier(.2,.8,.2,1), border-color 0.3s, box-shadow 0.3s, background 0.3s;
  overflow: hidden;
}
.premium-card::before {
  content: '';
  position: absolute;
  inset: 0;
  background: radial-gradient(110% 70% at 0% 0%, rgba(239,68,68,0.22), transparent 55%);
  opacity: 0;
  transition: opacity 0.4s ease;
  pointer-events: none;
}
.premium-card::after {
  content: '';
  position: absolute;
  inset: -1px;
  border-radius: 21px;
  padding: 1px;
  background: linear-gradient(135deg, rgba(239,68,68,0.55), transparent 40%, transparent 60%, rgba(239,68,68,0.35));
  -webkit-mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
          mask: linear-gradient(#000 0 0) content-box, linear-gradient(#000 0 0);
  -webkit-mask-composite: xor;
          mask-composite: exclude;
  opacity: 0;
  transition: opacity 0.4s ease;
  pointer-events: none;
}
.premium-card:hover {
  transform: translateY(-8px);
  border-color: rgba(239,68,68,0.7);
  box-shadow: 0 24px 50px -12px rgba(239,68,68,0.4);
  background: linear-gradient(160deg, rgba(30,18,22,0.95) 0%, rgba(16,10,14,0.92) 100%);
}
.premium-card:hover::before { opacity: 1; }
.premium-card:hover::after { opacity: 1; }
.premium-card-icon {
  position: relative;
  width: 56px; height: 56px;
  display: inline-flex; align-items: center; justify-content: center;
  border-radius: 14px;
  background: linear-gradient(135deg, #ef4444, #b91c1c);
  color: #fff;
  font-size: 22px;
  margin-bottom: 18px;
  box-shadow: 0 12px 28px -8px rgba(239,68,68,0.6);
  transition: transform 0.4s ease, box-shadow 0.4s ease;
}
.premium-card:hover .premium-card-icon {
  transform: scale(1.08) rotate(-6deg);
  box-shadow: 0 16px 36px -8px rgba(239,68,68,0.85);
}
.premium-card-title {
  color: #fff;
  font-weight: 700;
  font-size: 1.18rem;
  letter-spacing: -0.01em;
  margin-bottom: 8px;
  line-height: 1.25;
}
.premium-card-desc {
  color: rgba(220,220,225,0.78);
  font-size: 0.92rem;
  line-height: 1.55;
  margin-bottom: 16px;
}
.premium-card-tag {
  display: inline-block;
  font-size: 0.72rem;
  font-weight: 700;
  letter-spacing: 0.06em;
  text-transform: uppercase;
  padding: 5px 11px;
  border-radius: 999px;
  color: #fecaca;
  background: rgba(239,68,68,0.13);
  border: 1px solid rgba(239,68,68,0.4);
}

/* ----- Premium Card · STEP variant (numbered steps) ----- */
.premium-card-step { padding: 30px 24px 26px; text-align: left; }
.premium-card-number {
  display: inline-flex; align-items: center; justify-content: center;
  width: 52px; height: 52px;
  border-radius: 14px;
  background: linear-gradient(135deg, #ef4444, #b91c1c);
  color: #fff;
  font-size: 1.6rem;
  font-weight: 900;
  font-family: 'Figtree', system-ui, sans-serif;
  margin-bottom: 16px;
  box-shadow: 0 12px 26px -8px rgba(239,68,68,0.55);
  letter-spacing: -0.02em;
}
.premium-card-step:hover .premium-card-number {
  transform: scale(1.06) rotate(-4deg);
}
.premium-card-link {
  display: inline-flex; align-items: center;
  color: #ef4444; font-weight: 600; font-size: 0.92rem;
  background: transparent; border: none; padding: 0;
  transition: color 0.25s ease, transform 0.25s ease;
}
.premium-card-link:hover { color: #f87171; transform: translateX(3px); }

/* ----- Premium Card · COMPACT variant (channels/devices) ----- */
.premium-card-compact {
  text-align: center;
  padding: 22px 16px;
}
.premium-card-icon-compact {
  display: inline-flex; align-items: center; justify-content: center;
  width: 56px; height: 56px;
  border-radius: 16px;
  background: linear-gradient(135deg, rgba(239,68,68,0.18), rgba(239,68,68,0.05));
  border: 1px solid rgba(239,68,68,0.35);
  color: #ef4444;
  font-size: 1.55rem;
  margin: 0 auto 14px;
  transition: all 0.35s ease;
}
.premium-card-compact:hover .premium-card-icon-compact {
  background: linear-gradient(135deg, #ef4444, #b91c1c);
  color: #fff;
  transform: scale(1.1) rotate(-4deg);
  box-shadow: 0 12px 26px -8px rgba(239,68,68,0.65);
}
.premium-card-title-compact {
  color: #fff;
  font-weight: 700;
  font-size: 1rem;
  margin-bottom: 4px;
}
.premium-card-desc-compact {
  color: rgba(220,220,225,0.65);
  font-size: 0.78rem;
  line-height: 1.4;
}

/* ----- Premium Card · PLAN variant ----- */
.premium-card-plan {
  padding: 36px 28px 30px;
  display: flex; flex-direction: column;
  overflow: visible; /* allow badge above card */
}
.premium-card-plan::before,
.premium-card-plan::after { border-radius: 20px; }
.premium-card-plan-popular {
  border-color: rgba(239,68,68,0.7);
  background: linear-gradient(160deg, rgba(50,18,24,0.95) 0%, rgba(16,10,14,0.92) 100%);
  box-shadow: 0 24px 50px -14px rgba(239,68,68,0.45);
  transform: translateY(-4px);
}
.premium-card-plan-popular:hover {
  transform: translateY(-12px);
  box-shadow: 0 32px 60px -14px rgba(239,68,68,0.6);
}
.premium-card-badge {
  position: absolute;
  top: -14px; left: 50%;
  transform: translateX(-50%);
  padding: 6px 16px;
  border-radius: 999px;
  font-size: 0.72rem;
  font-weight: 800;
  text-transform: uppercase;
  letter-spacing: 0.08em;
  white-space: nowrap;
  z-index: 2;
  box-shadow: 0 8px 20px -6px rgba(0,0,0,0.4);
}
.premium-card-badge-green { background: linear-gradient(135deg, #10b981, #047857); color: #fff; }
.premium-card-badge-red   { background: linear-gradient(135deg, #ef4444, #b91c1c); color: #fff; }
.premium-card-badge-white { background: #fff; color: #111; }

.premium-card-plan-header { text-align: center; margin-bottom: 22px; }
.premium-card-plan-title {
  color: #fff; font-weight: 700; font-size: 1.15rem;
  letter-spacing: -0.01em; margin-bottom: 12px;
}
.premium-card-plan-price {
  font-family: 'Figtree', system-ui, sans-serif;
  font-size: 2.5rem;
  font-weight: 900;
  color: #fff;
  letter-spacing: -0.03em;
  display: flex;
  flex-wrap: nowrap;
  align-items: baseline;
  justify-content: center;
  gap: 4px;
  line-height: 1;
  white-space: nowrap;
}
.premium-card-plan-currency {
  font-size: 1.1rem;
  font-weight: 700;
  color: #ef4444;
  margin-right: 2px;
}
.premium-card-plan-cycle {
  font-size: 0.95rem;
  font-weight: 500;
  color: rgba(220,220,225,0.55);
  margin-left: 4px;
}
.premium-card-plan-features {
  list-style: none; padding: 0; margin: 0 0 26px 0;
  display: flex; flex-direction: column; gap: 11px;
}
.premium-card-plan-features li {
  display: flex; align-items: center; gap: 10px;
  color: rgba(225,225,230,0.88);
  font-size: 0.92rem;
  line-height: 1.4;
}
.premium-card-plan-features li i {
  flex-shrink: 0;
  width: 20px; height: 20px;
  display: inline-flex; align-items: center; justify-content: center;
  background: rgba(16,185,129,0.18);
  color: #10b981;
  border-radius: 50%;
  font-size: 0.65rem;
}
.premium-card-plan-cta {
  display: block;
  text-align: center;
  padding: 14px 20px;
  border-radius: 12px;
  font-weight: 700;
  font-size: 0.95rem;
  letter-spacing: 0.02em;
  transition: all 0.3s ease;
  margin-top: auto;
}
.premium-card-plan-cta-solid {
  background: linear-gradient(135deg, #ef4444, #b91c1c);
  color: #fff;
  box-shadow: 0 10px 28px -8px rgba(239,68,68,0.6);
}
.premium-card-plan-cta-solid:hover {
  transform: translateY(-2px);
  box-shadow: 0 14px 34px -8px rgba(239,68,68,0.85);
  filter: brightness(1.08);
}
.premium-card-plan-cta-ghost {
  background: rgba(255,255,255,0.04);
  color: #fff;
  border: 1px solid rgba(255,255,255,0.12);
}
.premium-card-plan-cta-ghost:hover {
  background: rgba(239,68,68,0.12);
  border-color: rgba(239,68,68,0.5);
  transform: translateY(-2px);
}

/* Glow button */
.glow-btn { position: relative; transition: transform 0.25s, box-shadow 0.3s; box-shadow: 0 0 0 rgba(239,68,68,0); overflow: hidden; }
.glow-btn:hover { transform: translateY(-3px); box-shadow: 0 12px 36px rgba(239,68,68,0.5); }
.glow-btn::after { content: ''; position: absolute; top: 0; left: -120%; width: 60%; height: 100%; background: linear-gradient(120deg, transparent, rgba(255,255,255,0.35), transparent); transform: skewX(-20deg); transition: left 0.6s; }
.glow-btn:hover::after { left: 140%; }

/* Section titles */
.section-title { letter-spacing: -0.02em; }

/* ===== Scroll progress bar ===== */
.scroll-progress { position: fixed; top: 0; left: 0; height: 3px; width: 0; z-index: 60; background: linear-gradient(90deg, #ef4444, #ff7a7a, #ef4444); box-shadow: 0 0 12px rgba(239,68,68,0.7); transition: width 0.1s linear; }

/* ===== Film grain (textura cinematográfica) ===== */
.film-grain { position: fixed; inset: 0; z-index: 55; pointer-events: none; opacity: 0.05; mix-blend-mode: overlay;
  background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='120' height='120'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='3' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
  animation: grainShift 0.6s steps(2) infinite; }
@keyframes grainShift { 0%{transform:translate(0,0);} 50%{transform:translate(-4px,3px);} 100%{transform:translate(3px,-2px);} }

/* ===== Reveal variants (acionados pelo IntersectionObserver -> .is-visible) ===== */
.reveal { opacity: 0; transition: opacity 0.7s cubic-bezier(0.22,1,0.36,1), transform 0.7s cubic-bezier(0.22,1,0.36,1); will-change: opacity, transform; }
.reveal-up { transform: translateY(46px); }
.reveal-left { transform: translateX(-46px); }
.reveal-right { transform: translateX(46px); }
.reveal-zoom { transform: scale(0.9); }
.reveal.is-visible { opacity: 1; transform: none; }

/* Stagger: atraso progressivo entre filhos da mesma grade */
.stagger .reveal:nth-child(1){ transition-delay: 0.05s; }
.stagger .reveal:nth-child(2){ transition-delay: 0.13s; }
.stagger .reveal:nth-child(3){ transition-delay: 0.21s; }
.stagger .reveal:nth-child(4){ transition-delay: 0.29s; }
.stagger .reveal:nth-child(5){ transition-delay: 0.37s; }
.stagger .reveal:nth-child(6){ transition-delay: 0.45s; }
.stagger .reveal:nth-child(7){ transition-delay: 0.53s; }
.stagger .reveal:nth-child(8){ transition-delay: 0.61s; }

/* Blog thumbnail (dark + accent vermelho, sem look de template) */
.blog-thumb { height: 12rem; background: radial-gradient(circle at 30% 20%, rgba(239,68,68,0.18), transparent 60%), linear-gradient(160deg, #18181b, #0a0a0c); border-bottom: 1px solid rgba(239,68,68,0.25); position: relative; overflow: hidden; }
.blog-thumb::after { content: ''; position: absolute; inset: 0; background: repeating-linear-gradient(45deg, rgba(255,255,255,0.02) 0 12px, transparent 12px 24px); }
.blog-thumb i { position: relative; z-index: 1; filter: drop-shadow(0 6px 18px rgba(239,68,68,0.45)); transition: transform 0.4s; }
.cine-card:hover .blog-thumb i { transform: scale(1.12) rotate(-4deg); }

/* Stat boxes */
.stat-box { transition: transform 0.3s; }
.stat-box:hover { transform: translateY(-6px) scale(1.03); }

/* Cinematic cards (generic) */
.cine-card { position: relative; background: linear-gradient(160deg, #18181b 0%, #0c0c0e 100%); border: 1px solid rgba(255,255,255,0.06); transition: transform 0.35s cubic-bezier(0.22,1,0.36,1), border-color 0.35s, box-shadow 0.35s; overflow: hidden; }
.cine-card::before { content: ''; position: absolute; inset: 0; background: radial-gradient(400px circle at var(--mx,50%) var(--my,0%), rgba(239,68,68,0.12), transparent 40%); opacity: 0; transition: opacity 0.4s; pointer-events: none; }
.cine-card:hover { transform: translateY(-8px); border-color: rgba(239,68,68,0.45); box-shadow: 0 18px 50px rgba(0,0,0,0.6), 0 0 0 1px rgba(239,68,68,0.15); }
.cine-card:hover::before { opacity: 1; }

.icon-badge { width: 56px; height: 56px; border-radius: 14px; display: flex; align-items: center; justify-content: center; background: linear-gradient(145deg, #ef4444, #991b1b); box-shadow: 0 8px 20px rgba(239,68,68,0.4); }

/* Steps */
.step-card { transition: transform 0.3s; }
.step-card:hover { transform: translateY(-6px); }
.step-circle { width: 80px; height: 80px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem; background: linear-gradient(145deg, #ef4444, #991b1b); box-shadow: 0 12px 34px rgba(239,68,68,0.45); animation: stepFloat 4s ease-in-out infinite; }
.step-card:nth-child(2) .step-circle { animation-delay: 0.5s; }
.step-card:nth-child(3) .step-circle { animation-delay: 1s; }
.step-card:nth-child(4) .step-circle { animation-delay: 1.5s; }
@keyframes stepFloat { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

/* Plans */
.plan-card { transition: transform 0.35s, border-color 0.35s, box-shadow 0.35s; }
.plan-card:hover { transform: translateY(-10px) scale(1.02); box-shadow: 0 24px 60px rgba(0,0,0,0.55); }
.plan-popular { box-shadow: 0 0 40px rgba(239,68,68,0.25); animation: popularPulse 3s ease-in-out infinite; }
@keyframes popularPulse { 0%,100% { box-shadow: 0 0 40px rgba(239,68,68,0.22); } 50% { box-shadow: 0 0 60px rgba(239,68,68,0.45); } }

/* Savings banner */
.savings-banner { background: linear-gradient(110deg, #dc2626, #16a34a); background-size: 200% auto; animation: shineText 8s linear infinite; box-shadow: 0 16px 50px rgba(0,0,0,0.4); }

/* FAQ */
.faq-item { transition: border-color 0.3s, box-shadow 0.3s; }
.faq-item:hover { border-color: rgba(239,68,68,0.4); box-shadow: 0 8px 24px rgba(0,0,0,0.4); }

/* Pulse soft */
.pulse-soft { animation: pulseSoft 2.4s ease-in-out infinite; }
@keyframes pulseSoft { 0%,100% { box-shadow: 0 0 0 0 rgba(249,115,22,0.0); } 50% { box-shadow: 0 0 18px 2px rgba(249,115,22,0.35); } }

/* ===== Scroll reveal (wired in onMounted via .scroll-animate) ===== */
.scroll-animate { opacity: 0; transform: translateY(40px); transition: opacity 0.9s ease-out, transform 0.9s ease-out; }
.scroll-animate.animate-fadeInUp { opacity: 1; transform: translateY(0); }
@keyframes fadeInUp { from { opacity: 0; transform: translateY(30px); } to { opacity: 1; transform: translateY(0); } }
.animate-fadeInUp { animation: fadeInUp 0.8s ease-out forwards; }

/* Sticky CTA */
.slide-up-enter-active, .slide-up-leave-active { transition: all 0.3s ease; }
.slide-up-enter-from { transform: translateY(100%); opacity: 0; }
.slide-up-leave-to { transform: translateY(100%); opacity: 0; }

/* Custom scrollbar */
::-webkit-scrollbar { width: 8px; }
::-webkit-scrollbar-track { background: #1f2937; }
::-webkit-scrollbar-thumb { background: #ef4444; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #dc2626; }

/* Pre wrap for credentials */
pre { word-wrap: break-word; word-break: break-all; white-space: pre-wrap; }

/* Reduced motion */
@media (prefers-reduced-motion: reduce) {
  .hero-bg img, .red-orb, .particle, .marquee-track, .gradient-text, .savings-banner, .step-circle, .plan-popular, .wheel, .pulse-soft, .hero-anim, .film-grain { animation: none !important; }
  .hero-anim, .reveal { opacity: 1; transform: none; }
  .film-grain { display: none; }
}
</style>
