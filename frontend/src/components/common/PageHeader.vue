<template>
  <header class="relative border-b border-white/10" :class="compact ? 'pt-24 pb-12 sm:pt-28 sm:pb-16' : 'pt-28 pb-16 sm:pt-32 sm:pb-20'">
    <ScreenshotWall v-if="wallConfig" v-bind="wallConfig" />
    <div
      class="relative mx-auto px-4 sm:px-6 lg:px-8"
      :class="[narrow ? 'max-w-3xl' : 'max-w-7xl', align === 'left' ? 'text-left' : 'text-center']"
    >
      <slot name="before" />
      <component :is="heading" class="gx-h font-bold text-white mb-5 leading-[1.08]" :class="headingClass">
        <span :class="brand ? 'gx-gt' : ''">{{ title }}</span>
        <span v-if="highlight" class="gx-gt"> {{ highlight }}</span>
      </component>
      <p
        v-if="subtitle"
        class="gx-muted text-lg sm:text-xl leading-relaxed"
        :class="align === 'left' ? 'max-w-4xl' : 'max-w-3xl mx-auto'"
      >
        {{ subtitle }}
      </p>
      <slot />
    </div>
  </header>
</template>

<script setup>
import { computed } from 'vue'
import ScreenshotWall from '@/components/common/ScreenshotWall.vue'
import { resolveHeroWall } from '@/data/heroWalls'

const props = defineProps({
  title: {
    type: String,
    required: true
  },
  highlight: {
    type: String,
    default: ''
  },
  subtitle: {
    type: String,
    default: ''
  },
  heading: {
    type: String,
    default: 'h1'
  },
  brand: {
    type: Boolean,
    default: false
  },
  compact: {
    type: Boolean,
    default: false
  },
  align: {
    type: String,
    default: 'center'
  },
  narrow: {
    type: Boolean,
    default: false
  },
  // name of an animated screenshot wall preset from data/heroWalls.js
  wall: {
    type: String,
    default: ''
  }
})

const wallConfig = computed(() => resolveHeroWall(props.wall))

const headingClass = computed(() => {
  return props.compact
    ? 'text-[clamp(30px,4vw,48px)]'
    : 'text-[clamp(36px,5vw,60px)]'
})
</script>
