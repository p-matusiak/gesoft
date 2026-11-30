<template>
  <div ref="root" class="shv" :class="{ 'is-paused': paused }" aria-hidden="true">
    <div class="sfv-glow"></div>
    <div class="sfv-ring sfv-ring--a"></div>
    <div class="sfv-ring sfv-ring--b"></div>

    <div class="shv-device" v-tilt="{ max: 7, lift: 0, perspective: 1200 }">
      <slot />
    </div>

    <span
      v-for="(logo, i) in badgeLogos"
      :key="logo.slug"
      class="sfv-badge"
      :class="`sfv-badge--${i}`"
      :style="{ '--brand': logo.color }"
    >
      <svg viewBox="0 0 24 24"><path :d="logo.path" /></svg>
    </span>

    <div v-if="$slots.card" class="sfv-card shv-card" :class="{ 'is-right': cardRight }">
      <p v-if="cardTitle" class="sfv-card-title">{{ cardTitle }}</p>
      <div class="shv-card-body"><slot name="card" /></div>
    </div>

    <div v-if="toasts.length" class="sfv-toasts">
      <div v-for="(toast, i) in toasts" :key="toast" class="sfv-toast" :style="{ '--t': i }">
        <span class="sfv-toast-dot"></span>{{ toast }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { vTilt } from '@/directives/tilt'
import techLogos from '@/data/techLogos.json'

/**
 * Shared frame for the animated hero illustrations on service pages: glow, orbit rings,
 * four floating technology badges, an optional floating card and cycling notifications.
 * The device in the middle comes from the default slot. Styles: assets/service-visuals.css.
 */
const props = defineProps({
  logos: { type: Array, default: () => [] }, // slugs from data/techLogos.json
  toasts: { type: Array, default: () => [] },
  cardTitle: { type: String, default: '' },
  cardRight: Boolean
})

const badgeLogos = computed(() =>
  props.logos.map((slug) => techLogos.logos.find((logo) => logo.slug === slug)).filter(Boolean).slice(0, 4)
)

const root = ref(null)
const paused = ref(false)
let io = null

onMounted(() => {
  io = new IntersectionObserver(([entry]) => { paused.value = !entry.isIntersecting })
  io.observe(root.value)
})

onBeforeUnmount(() => io?.disconnect())
</script>
