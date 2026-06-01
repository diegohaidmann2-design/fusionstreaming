<script setup>
import { ref, watch } from 'vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';
import Header from '@/Components/Header.vue';
import Footer from '@/Components/Footer.vue';
import { useCineEffects } from '@/Composables/useCineEffects';

const props = defineProps({
  posts: Object,
  categories: Array,
  selectedCategory: String,
  searchQuery: String
});

const { scrollProgress } = useCineEffects();

const page = usePage();
const searchQuery = ref(props.searchQuery || '');

const formatDate = (dateString) => {
  const date = new Date(dateString);
  return date.toLocaleDateString('pt-BR', { day: '2-digit', month: '2-digit', year: 'numeric' });
};

const handleSearch = () => {
  if (searchQuery.value.trim().length < 2) return;
  router.get('/blog', { search: searchQuery.value, category: props.selectedCategory });
};

watch(() => page.url, () => {
  const urlParams = new URLSearchParams(window.location.search);
  searchQuery.value = urlParams.get('search') || '';
});
</script>

<template>
  <div class="cine-page font-inter" data-testid="blog-index-page">
    <Head>
      <title>Blog Fusion Streaming - Dicas e Novidades sobre Streaming Premium</title>
      <meta name="description" content="Blog oficial da Fusion Streaming com dicas sobre streaming premium, configuração de IPTV, lançamentos e novidades do mundo do entretenimento digital." />
      <meta name="keywords" content="blog fusion streaming, dicas iptv, streaming premium blog, novidades streaming" />
      <meta name="robots" content="index, follow" />
      <link rel="canonical" href="/blog" />
      <meta property="og:title" content="Blog Fusion Streaming - Dicas sobre Streaming Premium" />
      <meta property="og:description" content="Blog oficial da Fusion Streaming com dicas e novidades sobre streaming premium." />
      <meta property="og:type" content="website" />
      <meta property="og:url" content="/blog" />
      <meta property="og:image" content="/images/fusioniptv-hero.jpg" />
    </Head>

    <div class="cine-scroll-progress" :style="{ width: scrollProgress + '%' }"></div>
    <div class="film-grain"></div>

    <Header />

    <!-- Hero -->
    <section class="cine-hero relative pt-36 pb-24 overflow-hidden">
      <div class="cine-hero-bg cine-parallax absolute inset-0">
        <img src="/images/fusioniptv-hero.jpg" alt="Blog Fusion Streaming" class="w-full h-full object-cover object-center" />
      </div>
      <div class="cine-grad-bottom absolute inset-0"></div>
      <div class="cine-vignette absolute inset-0"></div>
      <div class="cine-orb" style="top: 28%; left: 70%; transform: translate(-50%,-50%);"></div>

      <div class="relative z-20 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center space-y-6 max-w-4xl mx-auto">
          <span class="cine-badge reveal reveal-up"><i class="fas fa-newspaper"></i> BLOG OFICIAL</span>
          <h1 class="cine-title text-4xl sm:text-5xl lg:text-7xl font-extrabold reveal reveal-up">
            Blog <span class="gradient-text">Fusion Streaming</span>
          </h1>
          <p class="text-lg sm:text-2xl text-white/70 max-w-3xl mx-auto leading-relaxed reveal reveal-up">
            Dicas, novidades e guias sobre streaming premium e entretenimento digital.
          </p>
          <div class="flex flex-wrap justify-center gap-3 mt-8 reveal reveal-up">
            <span class="cine-badge"><i class="fas fa-book"></i> Guias Exclusivos</span>
            <span class="cine-badge--ghost cine-badge"><i class="fas fa-rocket"></i> Novidades IPTV</span>
            <span class="cine-badge"><i class="fas fa-lightbulb"></i> Dicas Premium</span>
          </div>
        </div>
      </div>
    </section>

    <!-- Search -->
    <section class="py-12 bg-[#0a0a0c]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mx-auto">
          <form @submit.prevent="handleSearch" class="relative" data-testid="blog-search-form">
            <input v-model="searchQuery" type="text" placeholder="Digite pelo menos 2 caracteres para buscar..." class="cine-input w-full pl-12 pr-28 py-4 rounded-full" data-testid="blog-search-input" />
            <i class="fas fa-search absolute left-4 top-1/2 transform -translate-y-1/2 text-white/40"></i>
            <button type="submit" class="glow-btn cine-btn-primary absolute right-2 top-1/2 transform -translate-y-1/2 px-6 py-2 font-medium rounded-full" data-testid="blog-search-btn">
              Buscar
            </button>
          </form>
        </div>
      </div>
    </section>

    <!-- Main -->
    <main class="py-16 bg-[#050505]">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Categories -->
        <div v-if="categories.length > 0" class="mb-12">
          <div class="flex flex-wrap gap-2 justify-center">
            <Link :href="route('blog.index')" :class="['px-4 py-2 rounded-full text-sm font-medium transition-colors duration-200', !selectedCategory ? 'cine-btn-primary text-white' : 'cine-btn-ghost']">
              Todos
            </Link>
            <Link v-for="category in categories" :key="category.id" :href="route('blog.index', { category: category.slug })" :class="['px-4 py-2 rounded-full text-sm font-medium transition-colors duration-200', selectedCategory === category.slug ? 'cine-btn-primary text-white' : 'cine-btn-ghost']">
              {{ category.name }}
            </Link>
          </div>
        </div>

        <!-- Posts Grid -->
        <div v-if="posts.data.length > 0" class="grid gap-8 md:grid-cols-2 lg:grid-cols-3 stagger">
          <article v-for="post in posts.data" :key="post.id" class="cine-card reveal reveal-up rounded-2xl overflow-hidden flex flex-col" :data-testid="`blog-post-${post.id}`">
            <!-- Featured Image -->
            <div v-if="post.featured_image" class="relative h-48 overflow-hidden">
              <img :src="`/storage/${post.featured_image}`" :alt="post.title" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" />
              <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent"></div>
              <div v-if="post.category" class="absolute top-4 left-4">
                <span class="cine-badge--solid cine-badge text-xs">{{ post.category?.name }}</span>
              </div>
            </div>
            <div v-else class="relative h-44 flex items-center justify-center" style="background: radial-gradient(circle at 30% 20%, rgba(239,68,68,0.18), transparent 60%), linear-gradient(160deg,#18181b,#0a0a0c);">
              <i class="fas fa-newspaper text-4xl text-red-500/70"></i>
            </div>

            <div class="p-6 flex flex-col flex-1">
              <div class="flex items-center flex-wrap text-xs text-white/45 mb-3 gap-x-2">
                <span><i class="fas fa-calendar mr-1"></i>{{ formatDate(post.published_at) }}</span>
                <span>•</span>
                <span><i class="fas fa-user mr-1"></i>{{ post.author?.name || 'Autor' }}</span>
                <template v-if="post.views_count && post.views_count > 0">
                  <span>•</span>
                  <span><i class="fas fa-eye mr-1"></i>{{ post.views_count }}</span>
                </template>
              </div>
              <h2 class="text-xl font-bold text-white mb-3 leading-tight">
                <Link :href="route('blog.show', post.slug)" class="hover:text-red-500 transition-colors duration-200">{{ post.title }}</Link>
              </h2>
              <p class="text-white/60 mb-4 leading-relaxed flex-1">{{ post.excerpt }}</p>
              <Link :href="route('blog.show', post.slug)" class="inline-flex items-center text-red-500 hover:text-red-400 font-medium transition-colors duration-200">
                Ler artigo completo <i class="fas fa-arrow-right ml-2"></i>
              </Link>
            </div>
          </article>
        </div>

        <!-- Empty -->
        <div v-else class="text-center py-16" data-testid="blog-empty">
          <div class="icon-badge icon-badge--round mx-auto mb-6" style="width:80px;height:80px;"><i class="fas fa-blog text-3xl"></i></div>
          <h3 class="text-2xl font-bold text-white mb-4">Nenhum post encontrado</h3>
          <p class="text-white/60 mb-8 max-w-md mx-auto">
            Não encontramos posts para os critérios selecionados. Em breve teremos conteúdo incrível sobre streaming premium!
          </p>
          <Link :href="route('home')" class="glow-btn cine-btn-primary px-8 py-3 rounded-lg font-semibold inline-block">
            <i class="fas fa-home mr-2"></i> Voltar ao Início
          </Link>
        </div>

        <!-- Pagination -->
        <div v-if="posts.links && posts.links.length > 3" class="mt-16">
          <nav class="flex flex-wrap justify-center gap-2">
            <template v-for="link in posts.links" :key="link.label">
              <Link v-if="link.url" :href="link.url" v-html="link.label" :class="['px-4 py-2 rounded-lg text-sm font-medium transition-colors duration-200', link.active ? 'cine-btn-primary text-white' : 'cine-btn-ghost']" />
              <span v-else v-html="link.label" class="px-4 py-2 rounded-lg text-sm text-white/30 cursor-not-allowed" />
            </template>
          </nav>
        </div>
      </div>
    </main>

    <!-- Newsletter CTA -->
    <section class="relative py-24 overflow-hidden bg-[#0a0a0c]">
      <div class="cine-orb" style="top: 50%; left: 50%; transform: translate(-50%,-50%); opacity:0.5;"></div>
      <div class="relative z-10 max-w-4xl mx-auto px-6 text-center">
        <h2 class="cine-title text-3xl sm:text-5xl font-bold text-white mb-6 reveal reveal-up">Fique por <span class="gradient-text">Dentro</span></h2>
        <p class="text-xl text-white/70 mb-10 reveal reveal-up">
          Receba as últimas novidades sobre streaming premium e dicas exclusivas diretamente no seu WhatsApp.
        </p>
        <div class="flex justify-center reveal reveal-up">
          <a href="https://wa.me/5527999999999?text=Olá,%20quero%20receber%20novidades%20do%20blog" target="_blank" class="glow-btn cine-btn-primary px-8 py-4 rounded-lg font-semibold text-center" data-testid="blog-newsletter-btn">
            <i class="fab fa-whatsapp mr-2"></i> Receber Novidades
          </a>
        </div>
      </div>
    </section>

    <Footer />
  </div>
</template>
