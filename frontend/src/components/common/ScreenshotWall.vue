<template>
  <div
    ref="root"
    class="pf-wall"
    :class="[`pf-wall--${variant}`, { 'pf-wall--portrait': portrait, 'pf-wall--logos': logos.length, 'is-paused': paused }]"
    aria-hidden="true"
  >
    <div class="pf-wall-plane">
      <div
        v-for="(column, index) in columns"
        :key="index"
        class="pf-wall-col"
        :class="index % 2 ? 'is-down' : 'is-up'"
        :style="{ '--pf-dur': `${46 + (index % 4) * 7}s` }"
      >
        <div class="pf-wall-track">
          <template v-if="logos.length">
            <div
              v-for="(logo, i) in column"
              :key="i"
              class="pf-logo"
              :style="{ '--logo': logo.color, '--logo-delay': `${((index * 3 + i) % 9) * 0.9}s` }"
            >
              <svg viewBox="0 0 24 24" role="presentation"><path :d="logo.path" /></svg>
              <span class="pf-logo-name">{{ logo.name }}</span>
            </div>
          </template>
          <template v-else>
            <img
              v-for="(src, i) in column"
              :key="i"
              :src="src"
              alt=""
              :width="portrait ? 300 : 480"
              :height="portrait ? 650 : 270"
              decoding="async"
              :loading="i < 3 ? 'eager' : 'lazy'"
            />
          </template>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'

/**
 * Endless 3D wall of screenshots (or technology logo tiles) used as a banner backdrop (PageHero / PageHeader `wall` prop).
 *   variant "side"   - wall on the right, text side faded out (left-aligned banners)
 *   variant "center" - walls on both edges, clear middle (centered banners)
 * Styles live in assets/portfolio-fx.css (.pf-wall*).
 */
const props = defineProps({
  images: {
    type: Array,
    default: () => []
  },
  // [{ name, color, path }] - 24x24 SVG path (Simple Icons); rendered as glowing tiles instead of screenshots
  logos: {
    type: Array,
    default: () => []
  },
  variant: {
    type: String,
    default: 'side'
  },
  portrait: {
    type: Boolean,
    default: false
  }
})

const PER_COLUMN = 5

const root = ref(null)
const paused = ref(false)

const columnCount = computed(() => {
  const base = props.variant === 'center' ? 6 : 4
  return props.portrait || props.logos.length ? base + (props.portrait ? 4 : 2) : base
})

// Each column cycles through the images from its own offset (so short sets still fill every
// column), then repeats itself once so translating the track by -50% loops seamlessly.
const columns = computed(() => {
  const list = props.logos.length ? props.logos : props.images
  if (!list.length) {
    return []
  }
  return Array.from({ length: columnCount.value }, (_, c) => {
    const shots = Array.from({ length: PER_COLUMN }, (_, i) => list[(c + i * columnCount.value) % list.length])
    return [...shots, ...shots]
  })
})

let observer = null
let frame = 0

const onPointerMove = (event) => {
  cancelAnimationFrame(frame)
  frame = requestAnimationFrame(() => {
    const el = root.value
    if (!el) {
      return
    }
    el.style.setProperty('--pf-x', ((event.clientX / window.innerWidth) - 0.5).toFixed(3))
    el.style.setProperty('--pf-y', ((event.clientY / window.innerHeight) - 0.5).toFixed(3))
  })
}

onMounted(() => {
  // Stop the infinite scroll while the banner is off screen
  observer = new IntersectionObserver(([entry]) => { paused.value = !entry.isIntersecting })
  observer.observe(root.value)

  if (window.matchMedia('(hover: hover) and (pointer: fine)').matches) {
    window.addEventListener('pointermove', onPointerMove, { passive: true })
  }
})

onBeforeUnmount(() => {
  observer?.disconnect()
  cancelAnimationFrame(frame)
  window.removeEventListener('pointermove', onPointerMove)
})
</script>
