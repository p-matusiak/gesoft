<template>
  <span ref="el">{{ display }}</span>
</template>

<script setup>
import { ref, watch, onMounted, onBeforeUnmount } from 'vue'

/** Counts a numeric value up from 0 the first time it scrolls into view; non-numeric values ("—") are shown as is. */
const props = defineProps({
  value: { type: [String, Number], required: true },
  duration: { type: Number, default: 1100 }
})

const el = ref(null)
const target = () => (/^\d+$/.test(String(props.value)) ? Number(props.value) : null)
const display = ref(String(props.value))
let io = null
let frame = 0

const run = () => {
  const end = target()
  if (end === null) {
    display.value = String(props.value)
    return
  }
  const start = performance.now()
  const tick = (now) => {
    const t = Math.min(1, (now - start) / props.duration)
    const eased = 1 - Math.pow(1 - t, 3)
    display.value = String(Math.round(end * eased))
    if (t < 1) {
      frame = requestAnimationFrame(tick)
    }
  }
  frame = requestAnimationFrame(tick)
}

watch(() => props.value, (value) => { display.value = String(value) })

onMounted(() => {
  if (target() === null || !('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    return
  }
  display.value = '0'
  io = new IntersectionObserver(([entry]) => {
    if (entry.isIntersecting) {
      io.disconnect()
      run()
    }
  }, { threshold: 0.6 })
  io.observe(el.value)
})

onBeforeUnmount(() => {
  io?.disconnect()
  cancelAnimationFrame(frame)
})
</script>
