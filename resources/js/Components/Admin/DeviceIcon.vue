<template>
  <component :is="iconComponent" :class="iconClass" />
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  device: {
    type: String,
    default: null // Allow null values
  },
  class: {
    type: String,
    default: 'h-5 w-5 text-gray-500'
  }
})

const iconClass = computed(() => props.class)

const iconComponent = computed(() => {
  // Handle null or undefined device values
  if (!props.device) {
    return DesktopIcon // Default fallback
  }
  
  const deviceType = props.device.toLowerCase()
  
  if (deviceType.includes('mobile') || deviceType.includes('phone')) {
    return MobileIcon
  } else if (deviceType.includes('tablet') || deviceType.includes('ipad')) {
    return TabletIcon
  } else {
    return DesktopIcon
  }
})

// Icon components
const DesktopIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
    </svg>
  `
}

const MobileIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a1 1 0 001-1V4a1 1 0 00-1-1H8a1 1 0 00-1 1v16a1 1 0 001 1z" />
    </svg>
  `
}

const TabletIcon = {
  template: `
    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
    </svg>
  `
}
</script>