<template>
  <section class="relative pt-28 sm:pt-32 lg:pt-36 pb-16 sm:pb-20 border-b border-white/10">
    <slot name="backdrop">
      <ScreenshotWall v-if="wallConfig" v-bind="wallConfig" />
    </slot>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="max-w-3xl">
        <p v-if="eyebrow" class="gx-badge gx-in mb-6"><span class="gx-dot" aria-hidden="true"></span>{{ eyebrow }}</p>
        <h1 class="gx-h text-white font-bold leading-[1.06] text-[clamp(34px,4.6vw,60px)] mb-5">
          {{ title }}
        </h1>
        <p v-if="subtitle" class="gx-muted text-lg sm:text-[19px] leading-relaxed max-w-2xl">
          {{ subtitle }}
        </p>
        <slot />
      </div>
    </div>
  </section>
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
  subtitle: {
    type: String,
    default: ''
  },
  eyebrow: {
    type: String,
    default: ''
  },
  // name of an animated screenshot wall preset from data/heroWalls.js
  wall: {
    type: String,
    default: ''
  }
})

const wallConfig = computed(() => resolveHeroWall(props.wall))
</script>
