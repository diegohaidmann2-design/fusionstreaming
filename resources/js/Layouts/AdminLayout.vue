<template>
  <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-red-50 dark:from-black dark:via-gray-900 dark:to-red-950 transition-all duration-300">
    <!-- Mobile menu overlay -->
    <div v-show="sidebarOpen" class="fixed inset-0 z-50 md:hidden">
      <div class="fixed inset-0 bg-black/60 backdrop-blur-sm" @click="sidebarOpen = false"></div>
      <div class="relative flex w-full max-w-xs flex-1 flex-col bg-gradient-to-b from-gray-50 via-white to-red-50 dark:from-black dark:via-gray-900 dark:to-red-950 shadow-2xl border-r border-gray-200 dark:border-red-600/30 min-h-screen h-full">
        <div class="absolute top-4 right-4">
          <button
            type="button"
            class="flex h-8 w-8 items-center justify-center rounded-full bg-gray-200 hover:bg-gray-300 dark:bg-white/20 dark:hover:bg-white/30 transition-colors"
            @click="sidebarOpen = false"
          >
            <svg class="h-5 w-5 text-gray-700 dark:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
            </svg>
          </button>
        </div>
        
        <!-- Mobile Logo and Navigation -->
        <div class="flex-1 overflow-y-auto pt-6 pb-4 min-h-0">
          <div class="flex items-center px-6 mb-8 border-b border-gray-200 dark:border-red-600/30 pb-6">
            <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-br from-red-500 to-red-700 rounded-lg shadow-lg ring-2 ring-red-400/30">
              <svg class="w-6 h-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div class="ml-3">
              <h1 class="text-lg font-bold text-gray-900 dark:text-white bg-gradient-to-r from-gray-900 via-red-600 to-red-700 dark:from-white dark:via-red-100 dark:to-red-200 bg-clip-text text-transparent">Fusion Streaming</h1>
              <p class="text-gray-500 dark:text-gray-300 text-xs font-medium tracking-wide">Admin Mobile</p>
            </div>
          </div>
          <nav class="space-y-2 px-4">
            <template v-for="item in navigation" :key="item.name">
              <Link
                :href="item.href"
                class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200"
                :class="item.current
                  ? 'bg-gradient-to-r from-red-100 to-red-200 dark:from-red-600/40 dark:to-red-700/40 text-red-800 dark:text-white shadow-lg backdrop-blur-sm border border-red-300 dark:border-red-500/40'
                  : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700/60 hover:text-gray-900 dark:hover:text-white hover:shadow-md hover:border-gray-300 dark:hover:border-slate-600/30 border border-transparent'"
              >
                <component :is="item.icon" class="mr-3 h-5 w-5 flex-shrink-0" />
                {{ item.name }}
              </Link>
            </template>
          </nav>
        </div>
      </div>
    </div>

    <!-- Desktop sidebar -->
    <div class="hidden md:fixed md:inset-y-0 md:flex md:w-72 md:flex-col z-30">
      <div class="flex min-h-0 flex-1 flex-col bg-gradient-to-b from-gray-50 via-white to-red-50 dark:from-black dark:via-gray-900 dark:to-red-950 shadow-2xl border-r border-gray-200 dark:border-red-600/30">
        <div class="flex flex-1 flex-col overflow-y-auto">
          <!-- Logo Section -->
          <div class="flex items-center px-6 py-6 bg-gradient-to-r from-gray-100/80 to-red-100/80 dark:from-black/80 dark:to-red-950/80 backdrop-blur-sm border-b border-gray-200 dark:border-red-600/30">
            <div class="flex items-center justify-center w-12 h-12 bg-gradient-to-br from-red-500 to-red-700 rounded-xl shadow-lg ring-2 ring-red-400/30">
              <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
              </svg>
            </div>
            <div class="ml-4">
              <h1 class="text-xl font-bold text-gray-900 dark:text-white bg-gradient-to-r from-gray-900 via-red-600 to-red-700 dark:from-white dark:via-red-100 dark:to-red-200 bg-clip-text text-transparent">Fusion Streaming</h1>
              <p class="text-gray-500 dark:text-gray-300 text-sm font-medium tracking-wide">Admin Panel</p>
            </div>
          </div>
          
          <!-- Navigation -->
          <nav class="mt-6 flex-1 px-4 space-y-2">
            <template v-for="item in navigation" :key="item.name">
              <div>
                <Link
                  :href="item.href"
                  class="group flex items-center px-4 py-3 text-sm font-medium rounded-xl transition-all duration-200 relative overflow-hidden"
                  :class="item.current
                    ? 'bg-gradient-to-r from-red-100 to-red-200 dark:from-red-600/40 dark:to-red-700/40 text-red-800 dark:text-white shadow-lg backdrop-blur-sm border border-red-300 dark:border-red-500/40'
                    : 'text-gray-600 dark:text-slate-300 hover:bg-gray-100 dark:hover:bg-slate-700/60 hover:text-gray-900 dark:hover:text-white hover:shadow-md hover:border-gray-300 dark:hover:border-slate-600/30 border border-transparent'"
                >
                  <div v-if="item.current" class="absolute inset-0 bg-gradient-to-r from-red-500/20 via-red-600/10 to-transparent"></div>
                  <component :is="item.icon" 
                    class="mr-3 h-5 w-5 flex-shrink-0 relative z-10"
                    :class="item.current ? 'text-red-800 dark:text-white drop-shadow-sm' : 'text-gray-500 dark:text-slate-400 group-hover:text-gray-900 dark:group-hover:text-white'"
                  />
                  <span class="relative z-10">{{ item.name }}</span>
                  <div v-if="item.current" class="absolute right-3 w-2 h-2 bg-red-400 rounded-full animate-pulse shadow-lg"></div>
                </Link>
                
                <!-- Submenu -->
                <div v-if="item.children && item.current" class="mt-2 ml-4 space-y-1">
                  <Link
                    v-for="child in item.children"
                    :key="child.name"
                    :href="child.href"
                    class="group flex items-center px-4 py-2 text-sm font-medium rounded-lg transition-all duration-200"
                    :class="child.current
                      ? 'bg-red-100 dark:bg-white/30 text-red-800 dark:text-white shadow-md'
                      : 'text-gray-600 dark:text-white/70 hover:bg-gray-100 dark:hover:bg-white/10 hover:text-gray-900 dark:hover:text-white'"
                  >
                    <svg class="mr-3 h-4 w-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                    {{ child.name }}
                  </Link>
                </div>
              </div>
            </template>
          </nav>
          
          <!-- Bottom section with theme toggle -->
          <div class="p-4 border-t border-gray-200 dark:border-white/20">
            <button
              @click="toggleDarkMode"
              class="w-full flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 dark:text-white/80 bg-gray-200 dark:bg-white/10 hover:bg-gray-300 dark:hover:bg-white/20 rounded-lg transition-all duration-200"
            >
              <svg v-if="!isDark" class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
              </svg>
              <svg v-else class="h-4 w-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
              {{ isDark ? 'Modo Claro' : 'Modo Escuro' }}
            </button>
          </div>
        </div>
      </div>
    </div>

    <!-- Main content -->
    <div class="flex flex-1 flex-col md:pl-72">
      <!-- Top bar -->
      <div class="sticky top-0 z-20 bg-white/90 dark:bg-black/90 backdrop-blur-xl border-b border-gray-200 dark:border-red-600/30 shadow-2xl">
        <div class="flex h-16 flex-shrink-0 items-center justify-between px-6">
          <div class="flex items-center">
            <button
              type="button"
              class="mr-4 p-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200 dark:hover:bg-red-600/30 rounded-xl transition-all duration-200 md:hidden shadow-sm border border-gray-300 dark:border-red-600/30"
              @click="sidebarOpen = true"
            >
              <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
              </svg>
            </button>
            
            <!-- Breadcrumb/Page Title -->
            <div class="hidden md:block">
              <h1 class="text-xl font-bold bg-gradient-to-r from-gray-900 via-red-600 to-red-700 dark:from-white dark:via-red-100 dark:to-red-200 bg-clip-text text-transparent">{{ pageTitle || 'Dashboard' }}</h1>
              <p v-if="pageDescription" class="text-sm text-gray-500 dark:text-gray-300 font-medium tracking-wide">{{ pageDescription }}</p>
            </div>
          </div>
          
          <div class="flex items-center space-x-2 md:space-x-4">
            <!-- Dark mode toggle (mobile) -->
            <button
              @click="toggleDarkMode"
              class="md:hidden p-2 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200 dark:hover:bg-red-600/30 rounded-xl transition-all duration-200 shadow-sm border border-gray-300 dark:border-red-600/30 bg-gray-100 dark:bg-black/50"
            >
              <svg v-if="!isDark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
              </svg>
              <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </button>
            
            <!-- Dark mode toggle (desktop) -->
            <button
              @click="toggleDarkMode"
              class="hidden md:flex p-2.5 text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-200 dark:hover:bg-red-600/30 rounded-xl transition-all duration-200 shadow-sm border border-gray-300 dark:border-red-600/30 bg-gray-100 dark:bg-black/50 hover:shadow-lg"
            >
              <svg v-if="!isDark" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z" />
              </svg>
              <svg v-else class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z" />
              </svg>
            </button>
            
            <!-- User dropdown -->
            <Dropdown align="right" width="48">
              <template #trigger>
                <button class="flex items-center text-sm font-semibold text-gray-700 dark:text-gray-200 hover:text-gray-900 dark:hover:text-white bg-gray-100 dark:bg-black/70 hover:bg-gray-200 dark:hover:bg-red-600/30 px-4 py-2.5 rounded-xl border border-gray-300 dark:border-red-600/40 shadow-lg hover:shadow-xl transition-all duration-200 backdrop-blur-sm">
                  <div class="w-8 h-8 bg-gradient-to-br from-red-500 to-red-700 rounded-full flex items-center justify-center text-white font-semibold text-xs mr-3 shadow-lg ring-2 ring-red-400/40">
                    {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                  </div>
                  <span class="hidden md:block">{{ $page.props.auth.user.name }}</span>
                  <svg class="ml-2 -mr-0.5 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                  </svg>
                </button>
              </template>
              
              <template #content>
                <div class="px-4 py-3 border-b border-gray-200 dark:border-red-600/30 bg-gradient-to-r from-gray-100/90 to-red-100/90 dark:from-black/90 dark:to-red-950/90">
                  <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ $page.props.auth.user.name }}</p>
                  <p class="text-xs text-gray-500 dark:text-gray-300">{{ $page.props.auth.user.email }}</p>
                </div>
                <DropdownLink href="/profile" class="flex items-center">
                  <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                  </svg>
                  Perfil
                </DropdownLink>
                <DropdownLink href="/" class="flex items-center">
                  <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                  </svg>
                  Ver Site
                </DropdownLink>
                <DropdownLink href="/logout" method="post" as="button" class="flex items-center text-red-400 hover:text-red-300">
                  <svg class="w-4 h-4 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                  </svg>
                  Logout
                </DropdownLink>
              </template>
            </Dropdown>
          </div>
        </div>
      </div>

      <!-- Page content -->
      <main class="flex-1 p-6">
        <div class="max-w-7xl mx-auto">
          <slot />
        </div>
      </main>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue'
import { usePage, Link } from '@inertiajs/vue3'
import Dropdown from '@/Components/Dropdown.vue'
import DropdownLink from '@/Components/DropdownLink.vue'

const props = defineProps({
  pageTitle: String,
  pageDescription: String,
})

const page = usePage()

// Dark mode state
const isDark = ref(false)

// Initialize dark mode from localStorage or system preference
onMounted(() => {
  // Check localStorage first
  const savedTheme = localStorage.getItem('theme')
  if (savedTheme) {
    isDark.value = savedTheme === 'dark'
  } else {
    // Check system preference
    isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches
  }
  
  // Apply initial theme
  updateTheme()
})

// Watch for changes and update DOM
watch(isDark, () => {
  updateTheme()
})

// Update theme function
const updateTheme = () => {
  if (isDark.value) {
    document.documentElement.classList.add('dark')
    localStorage.setItem('theme', 'dark')
  } else {
    document.documentElement.classList.remove('dark')
    localStorage.setItem('theme', 'light')
  }
}

// Toggle theme function
const toggleDarkMode = () => {
  isDark.value = !isDark.value
}

const sidebarOpen = ref(false)

// Navigation items
const navigation = computed(() => {
  const currentPath = window.location.pathname;
  
  return [
    {
      name: 'Dashboard',
      href: '/admin',
      icon: 'DashboardIcon',
      current: currentPath === '/admin'
    },
    {
      name: 'Leads',
      href: '/admin/leads',
      icon: 'UsersIcon',
      current: currentPath === '/admin/leads'
    },
    {
      name: 'Visitantes',
      href: '/admin/visitors',
      icon: 'ChartBarIcon',
      current: currentPath === '/admin/visitors'
    },
    {
      name: 'Interessados Blog',
      href: '/admin/blog-subscribers',
      icon: 'MailIcon',
      current: currentPath.startsWith('/admin/blog-subscribers')
    },
    {
      name: 'Chat Sessions',
      href: '/admin/chat-sessions',
      icon: 'ChatIcon',
      current: currentPath.startsWith('/admin/chat-sessions')
    },
    {
      name: 'Base de Conhecimento',
      href: '/admin/knowledge-base',
      icon: 'BrainIcon',
      current: currentPath.startsWith('/admin/knowledge-base')
    },
    {
      name: 'Blog',
      href: '/admin/blog',
      icon: 'DocumentTextIcon',
      current: currentPath.startsWith('/admin/blog'),
      children: [
        {
          name: 'Posts',
          href: '/admin/blog',
          current: currentPath.startsWith('/admin/blog') && !currentPath.includes('categories')
        },
        {
          name: 'Categorias',
          href: '/admin/blog/categories',
          current: currentPath.startsWith('/admin/blog/categories')
        }
      ]
    },
    {
      name: 'Configurações E-mail',
      href: '/admin/email-settings',
      icon: 'MailIcon',
      current: currentPath.startsWith('/admin/email-settings')
    },
    {
      name: 'Sistema de Teste',
      href: '/admin/test-links',
      icon: 'TestIcon',
      current: currentPath.startsWith('/admin/test-'),
      children: [
        {
          name: 'Links de Teste',
          href: '/admin/test-links',
          current: currentPath.startsWith('/admin/test-links')
        },
        {
          name: 'Solicitações',
          href: '/admin/test-requests',
          current: currentPath.startsWith('/admin/test-requests')
        },
        {
          name: 'Relatórios',
          href: '/admin/test-reports',
          current: currentPath.startsWith('/admin/test-reports')
        },
        {
          name: 'Templates',
          href: '/admin/test-templates',
          current: currentPath.startsWith('/admin/test-templates')
        }
      ]
    },
    {
      name: 'Contatos',
      href: '/admin/contacts',
      icon: 'ContactIcon',
      current: currentPath.startsWith('/admin/contacts')
    }
  ]
})

// Icon components (using Heroicons as strings for simplicity)
const DashboardIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z" />
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 5a2 2 0 012-2h4a2 2 0 012 2v6a2 2 0 01-2 2H10a2 2 0 01-2-2V5z" />
    </svg>
  `
}

const UsersIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
    </svg>
  `
}

const ChartBarIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
    </svg>
  `
}

const DocumentTextIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
    </svg>
  `
}

const MailIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  `
}

const DatabaseIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4" />
    </svg>
  `
}

const ChatIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
    </svg>
  `
}

const TestIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  `
}

const BrainIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
    </svg>
  `
}

const ContactIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
    </svg>
  `
}
</script>

<style scoped>
.dark {
  color-scheme: dark;
}
</style>