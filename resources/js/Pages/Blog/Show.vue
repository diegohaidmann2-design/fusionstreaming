<script setup>
import { Head, Link } from '@inertiajs/vue3'
import { computed, ref } from 'vue'
import Header from '@/Components/Header.vue'
import Footer from '@/Components/Footer.vue'
import NewsletterModal from '@/Components/NewsletterModal.vue'
import { useCineEffects } from '@/Composables/useCineEffects'

const props = defineProps({
  post: { type: Object, required: true },
  relatedPosts: { type: Array, default: () => [] }
})

const { scrollProgress } = useCineEffects()

const isNewsletterModalOpen = ref(false)
const openNewsletterModal = () => { isNewsletterModalOpen.value = true }
const closeNewsletterModal = () => { isNewsletterModalOpen.value = false }

const formatDate = (dateString) => {
  const date = new Date(dateString)
  return date.toLocaleDateString('pt-BR', { year: 'numeric', month: 'long', day: 'numeric' })
}

const shareUrl = computed(() => {
  if (typeof window !== 'undefined') return window.location.href
  return `${window.location?.origin || ''}/blog/${props.post.slug}`
})

const copyUrl = async () => {
  try {
    await navigator.clipboard.writeText(shareUrl.value)
    alert('Link copiado para a área de transferência!')
  } catch (err) {
    const textArea = document.createElement('textarea')
    textArea.value = shareUrl.value
    document.body.appendChild(textArea)
    textArea.select()
    document.execCommand('copy')
    document.body.removeChild(textArea)
    alert('Link copiado para a área de transferência!')
  }
}
</script>

<template>
  <div class="cine-page font-inter" data-testid="blog-show-page">
    <Head :title="post.title + ' - Blog Fusion Streaming'" />

    <div class="cine-scroll-progress" :style="{ width: scrollProgress + '%' }"></div>
    <div class="film-grain"></div>

    <Header />

    <main class="pt-28 pb-20 bg-[#050505]">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm">
            <li class="inline-flex items-center">
              <Link :href="route('home')" class="inline-flex items-center font-medium text-white/60 hover:text-red-500 transition-colors">
                <i class="fas fa-home mr-2"></i> Início
              </Link>
            </li>
            <li>
              <div class="flex items-center">
                <i class="fas fa-chevron-right text-white/30 text-xs mx-2"></i>
                <Link :href="route('blog.index')" class="font-medium text-white/60 hover:text-red-500 transition-colors">Blog</Link>
              </div>
            </li>
            <li aria-current="page">
              <div class="flex items-center">
                <i class="fas fa-chevron-right text-white/30 text-xs mx-2"></i>
                <span class="font-medium text-white/40 truncate max-w-[200px]">{{ post.title }}</span>
              </div>
            </li>
          </ol>
        </nav>

        <!-- Article -->
        <article class="cine-card rounded-2xl overflow-hidden reveal reveal-up">
          <div v-if="post.featured_image" class="relative h-64 md:h-96 overflow-hidden">
            <img :src="`/storage/${post.featured_image}`" :alt="post.title" class="w-full h-full object-cover" />
            <div class="absolute inset-0 bg-gradient-to-t from-[#0c0c0e] via-transparent to-transparent"></div>
          </div>

          <div class="p-6 md:p-12">
            <!-- Meta -->
            <div class="flex flex-wrap items-center gap-4 mb-6 text-sm text-white/50">
              <div class="flex items-center"><i class="far fa-calendar mr-2 text-red-500"></i>{{ formatDate(post.published_at) }}</div>
              <div v-if="post.category" class="flex items-center"><i class="fas fa-tag mr-2 text-red-500"></i>{{ post.category?.name }}</div>
              <div v-if="post.author" class="flex items-center"><i class="far fa-user mr-2 text-red-500"></i>{{ post.author?.name }}</div>
              <div v-if="post.views_count && post.views_count > 0" class="flex items-center"><i class="far fa-eye mr-2 text-red-500"></i>{{ post.views_count }} visualizações</div>
            </div>

            <h1 class="cine-title text-3xl md:text-5xl font-extrabold text-white mb-6 leading-tight">{{ post.title }}</h1>

            <div class="text-lg text-white/70 mb-8 leading-relaxed border-l-4 border-red-500 pl-4 bg-white/5 p-4 rounded-r-lg">
              {{ post.excerpt }}
            </div>

            <!-- Content -->
            <div class="prose prose-lg prose-invert max-w-none cine-prose prose-headings:text-white prose-p:text-white/75 prose-a:text-red-500 prose-a:no-underline hover:prose-a:underline prose-strong:text-white prose-img:rounded-lg prose-img:shadow-lg" v-html="post.content"></div>

            <!-- Tags -->
            <div v-if="post.meta_data && post.meta_data.meta_keywords && post.meta_data.meta_keywords.length > 0" class="mt-12 pt-8 border-t border-white/10">
              <h3 class="text-lg font-semibold text-white mb-4">Tags</h3>
              <div class="flex flex-wrap gap-2">
                <span v-for="tag in post.meta_data.meta_keywords" :key="tag" class="cine-badge text-xs">#{{ tag }}</span>
              </div>
            </div>

            <!-- Newsletter -->
            <div class="mt-12 pt-8 border-t border-white/10">
              <h3 class="text-lg font-semibold text-white mb-4">Receber Atualizações</h3>
              <div class="cine-card rounded-lg p-6 border-red-500/20">
                <p class="text-white/70 mb-4">Gostou deste conteúdo? Receba atualizações sobre novos posts diretamente no seu WhatsApp!</p>
                <button @click="openNewsletterModal" class="glow-btn cine-btn-primary inline-flex items-center px-6 py-3 font-semibold rounded-lg" data-testid="blog-newsletter-open">
                  <i class="fab fa-whatsapp mr-2 text-lg"></i> Receber no WhatsApp
                </button>
              </div>
            </div>

            <!-- Share -->
            <div class="mt-8 pt-6 border-t border-white/10">
              <h3 class="text-lg font-semibold text-white mb-4">Compartilhar</h3>
              <div class="flex flex-wrap items-center gap-4">
                <a :href="`https://wa.me/?text=${encodeURIComponent(post.title + ' - ' + shareUrl)}`" target="_blank" class="glow-btn cine-btn-primary inline-flex items-center px-4 py-2 rounded-lg" data-testid="blog-share-whatsapp">
                  <i class="fab fa-whatsapp mr-2 text-lg"></i> WhatsApp
                </a>
                <button @click="copyUrl" class="glow-btn cine-btn-ghost inline-flex items-center px-4 py-2 rounded-lg" data-testid="blog-copy-link">
                  <i class="far fa-copy mr-2"></i> Copiar Link
                </button>
              </div>
            </div>
          </div>
        </article>

        <!-- Related -->
        <section v-if="relatedPosts && relatedPosts.length > 0" class="mt-16">
          <div class="mb-8">
            <h2 class="cine-title text-2xl md:text-4xl font-bold text-white mb-3">Posts Relacionados</h2>
            <p class="text-white/55">Confira outros conteúdos que podem interessar você</p>
          </div>

          <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3 stagger">
            <article v-for="relatedPost in relatedPosts" :key="relatedPost.id" class="cine-card reveal reveal-up rounded-xl overflow-hidden flex flex-col" :data-testid="`related-post-${relatedPost.id}`">
              <div v-if="relatedPost.featured_image" class="relative h-48 overflow-hidden">
                <img :src="`/storage/${relatedPost.featured_image}`" :alt="relatedPost.title" class="w-full h-full object-cover transition-transform duration-500 hover:scale-110" />
                <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-transparent"></div>
                <div v-if="relatedPost.category" class="absolute top-4 left-4">
                  <span class="cine-badge--solid cine-badge text-xs">{{ relatedPost.category?.name }}</span>
                </div>
              </div>
              <div v-else class="relative h-40 flex items-center justify-center" style="background: radial-gradient(circle at 30% 20%, rgba(239,68,68,0.18), transparent 60%), linear-gradient(160deg,#18181b,#0a0a0c);">
                <i class="fas fa-newspaper text-3xl text-red-500/70"></i>
              </div>
              <div class="p-6 flex flex-col flex-1">
                <div class="flex items-center flex-wrap text-xs text-white/45 mb-3 gap-x-2">
                  <span><i class="far fa-calendar mr-1"></i>{{ formatDate(relatedPost.published_at) }}</span>
                  <span>•</span>
                  <span><i class="far fa-user mr-1"></i>{{ relatedPost.author?.name || 'Autor' }}</span>
                </div>
                <h3 class="text-lg font-bold text-white mb-3 leading-tight">
                  <Link :href="route('blog.show', relatedPost.slug)" class="hover:text-red-500 transition-colors duration-200">{{ relatedPost.title }}</Link>
                </h3>
                <p class="text-white/60 mb-4 leading-relaxed text-sm flex-1">
                  {{ relatedPost.excerpt && relatedPost.excerpt.length > 100 ? relatedPost.excerpt.substring(0, 100) + '...' : relatedPost.excerpt }}
                </p>
                <Link :href="route('blog.show', relatedPost.slug)" class="inline-flex items-center text-red-500 hover:text-red-400 font-medium transition-colors duration-200 text-sm">
                  Ler mais <i class="fas fa-arrow-right ml-1"></i>
                </Link>
              </div>
            </article>
          </div>
        </section>

        <!-- Back -->
        <div class="mt-12 text-center">
          <Link :href="route('blog.index')" class="glow-btn cine-btn-primary inline-flex items-center px-6 py-3 font-semibold rounded-lg" data-testid="blog-back">
            <i class="fas fa-arrow-left mr-2"></i> Voltar ao Blog
          </Link>
        </div>
      </div>
    </main>

    <Footer />

    <NewsletterModal :is-open="isNewsletterModalOpen" :post-id="post.id" @close="closeNewsletterModal" />
  </div>
</template>

<style scoped>
/* Dark-friendly prose tweaks */
.cine-prose :deep(h2) {
  font-size: 1.75rem;
  font-weight: 800;
  color: #ffffff;
  margin-top: 2.25rem;
  margin-bottom: 1rem;
  line-height: 1.3;
}
.cine-prose :deep(h3) {
  font-size: 1.35rem;
  font-weight: 700;
  color: #ffffff;
  margin-top: 1.75rem;
  margin-bottom: 0.75rem;
}
.cine-prose :deep(p) {
  color: rgba(255, 255, 255, 0.75);
  margin-bottom: 1.25rem;
  line-height: 1.75;
}
.cine-prose :deep(strong) {
  color: #ffffff;
  font-weight: 700;
}
.cine-prose :deep(ul) {
  list-style-type: disc !important;
  padding-left: 1.5rem !important;
  margin-bottom: 1.25rem;
}
.cine-prose :deep(ol) {
  list-style-type: decimal !important;
  padding-left: 1.5rem !important;
  margin-bottom: 1.25rem;
}
.cine-prose :deep(blockquote) { border-left-color: #ef4444; color: rgba(255,255,255,0.7); }
.cine-prose :deep(code) { color: #ff7a7a; background: rgba(239,68,68,0.1); padding: 0.1em 0.35em; border-radius: 4px; }
.cine-prose :deep(li) { color: rgba(255,255,255,0.75); margin-bottom: 0.5rem; line-height: 1.6; }
.cine-prose :deep(hr) { border-color: rgba(255,255,255,0.1); }
</style>
