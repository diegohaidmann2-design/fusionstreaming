<template>
  <div class="bg-white dark:bg-gradient-to-br dark:from-slate-800 dark:to-slate-900 rounded-xl shadow-lg p-6 border border-gray-200 dark:border-slate-700/60 hover:shadow-xl dark:hover:shadow-2xl dark:hover:shadow-red-900/20 transition-all duration-300 transform hover:-translate-y-1 dark:hover:border-red-800/40">
    <div class="flex items-center justify-between">
      <div class="flex-1">
        <p class="text-sm font-semibold text-gray-600 dark:text-slate-400 uppercase tracking-wider">
          {{ title }}
        </p>
        <p class="text-3xl font-bold text-gray-900 dark:text-slate-100 mt-2 bg-gradient-to-r from-gray-900 to-red-600 dark:from-slate-100 dark:to-red-400 bg-clip-text text-transparent">
          {{ formatValue(value) }}
        </p>
        <div v-if="change" class="flex items-center mt-2">
          <span 
            :class="[
              'text-sm font-medium flex items-center',
              change.type === 'increase' ? 'text-green-600' : 'text-red-600'
            ]"
          >
            <svg 
              v-if="change.type === 'increase'" 
              class="w-4 h-4 mr-1" 
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
            </svg>
            <svg 
              v-else 
              class="w-4 h-4 mr-1" 
              fill="none" 
              stroke="currentColor" 
              viewBox="0 0 24 24"
            >
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
            </svg>
            {{ change.value }}%
          </span>
          <span class="text-xs text-gray-500 dark:text-slate-400 ml-2">
            vs último mês
          </span>
        </div>
      </div>
      <div 
        :class="[
          'w-12 h-12 rounded-xl flex items-center justify-center text-white text-xl bg-gradient-to-br shadow-lg ring-2 ring-white/20 dark:ring-slate-700/50',
          gradient || 'from-red-500 to-red-600 dark:from-red-600 dark:to-red-700'
        ]"
      >
        {{ icon }}
      </div>
    </div>
  </div>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  value: {
    type: [Number, String],
    required: true
  },
  icon: {
    type: String,
    default: '📊'
  },
  gradient: {
    type: String,
    default: 'from-red-500 to-red-600'
  },
  change: {
    type: Object,
    default: null
  }
})

const formatValue = (value) => {
  if (typeof value === 'number' && value >= 1000) {
    return (value / 1000).toFixed(1) + 'k'
  }
  return value
}
</script>