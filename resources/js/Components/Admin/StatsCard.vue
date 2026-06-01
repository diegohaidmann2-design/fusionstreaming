<template>
  <div class="bg-gradient-to-br from-gray-900 via-black to-gray-800 rounded-2xl shadow-2xl border border-red-600/30 overflow-hidden transform hover:scale-105 transition-all duration-300 group hover:border-red-500/50">
    <div class="p-6">
      <div class="flex items-center justify-between">
        <div class="flex-1">
          <p class="text-sm font-medium text-gray-400 uppercase tracking-wider">
            {{ title }}
          </p>
          <p class="mt-2 text-3xl font-bold bg-gradient-to-r from-white to-red-100 bg-clip-text text-transparent">
            {{ value }}
          </p>
          <div class="mt-3 flex items-center text-sm">
            <span :class="changeColorClass" class="font-semibold">
              +{{ change }}
            </span>
            <span class="ml-2 text-gray-400">
              {{ changeLabel }}
            </span>
          </div>
        </div>
        <div :class="iconBgClass" class="flex-shrink-0 p-3 rounded-2xl shadow-lg group-hover:shadow-xl transition-all duration-300 group-hover:scale-110">
          <component :is="iconComponent" 
            class="h-8 w-8 text-white drop-shadow-sm"
          />
        </div>
      </div>
    </div>
    <div class="h-1 bg-gradient-to-r" :class="gradientClass"></div>
    <div class="absolute inset-0 bg-gradient-to-br from-red-500/5 via-transparent to-red-700/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
  </div>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  title: {
    type: String,
    required: true
  },
  value: {
    type: [String, Number],
    required: true
  },
  change: {
    type: [String, Number],
    required: true
  },
  changeLabel: {
    type: String,
    required: true
  },
  icon: {
    type: String,
    required: true
  },
  color: {
    type: String,
    default: 'blue',
    validator: (value) => ['blue', 'green', 'yellow', 'red', 'purple'].includes(value)
  }
})

const colorClasses = {
  blue: {
    iconBg: 'bg-gradient-to-br from-blue-500 to-blue-600',
    gradient: 'from-blue-400 to-blue-600',
    change: 'text-blue-600 dark:text-blue-400'
  },
  green: {
    iconBg: 'bg-gradient-to-br from-green-500 to-green-600',
    gradient: 'from-green-400 to-green-600',
    change: 'text-green-600 dark:text-green-400'
  },
  yellow: {
    iconBg: 'bg-gradient-to-br from-yellow-500 to-yellow-600',
    gradient: 'from-yellow-400 to-yellow-600',
    change: 'text-yellow-600 dark:text-yellow-400'
  },
  red: {
    iconBg: 'bg-gradient-to-br from-red-500 to-red-600',
    gradient: 'from-red-400 to-red-600',
    change: 'text-red-600 dark:text-red-400'
  },
  purple: {
    iconBg: 'bg-gradient-to-br from-purple-500 to-purple-600',
    gradient: 'from-purple-400 to-purple-600',
    change: 'text-purple-600 dark:text-purple-400'
  }
}

const iconBgClass = computed(() => colorClasses[props.color].iconBg)
const gradientClass = computed(() => colorClasses[props.color].gradient)
const changeColorClass = computed(() => colorClasses[props.color].change)

// Icon components
const iconComponents = {
  UsersIcon: {
    template: `
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z" />
      </svg>
    `
  },
  ChartBarIcon: {
    template: `
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
      </svg>
    `
  },
  TrendingUpIcon: {
    template: `
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
      </svg>
    `
  },
  DocumentTextIcon: {
    template: `
      <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
      </svg>
    `
  }
}

const iconComponent = computed(() => iconComponents[props.icon] || iconComponents.UsersIcon)
</script>