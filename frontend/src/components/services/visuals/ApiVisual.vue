<template>
  <VisualStage :logos="['stripe', 'googlemaps', 'docker', 'redis']" :toasts="tm('heroVisuals.api.toasts')" :card-title="t('heroVisuals.api.card')">
    <div class="shv-hub">
      <svg class="shv-hub-lines" viewBox="-200 -200 400 400">
        <line v-for="node in nodes" :key="node.label" x1="0" y1="0" :x2="node.x" :y2="node.y" />
      </svg>
      <div class="shv-hub-core"><span>API</span></div>
      <template v-for="(node, i) in nodes" :key="node.label">
        <span class="shv-hub-node" :style="{ '--x': `${node.x}px`, '--y': `${node.y}px`, '--n': i }">{{ node.label }}</span>
        <span class="shv-packet" :style="{ '--x': `${node.x}px`, '--y': `${node.y}px`, '--n': i }"></span>
        <span class="shv-packet is-back" :style="{ '--x': `${node.x}px`, '--y': `${node.y}px`, '--n': i }"></span>
      </template>
    </div>
    <template #card>
      <div class="shv-queue">
        <span v-for="n in 4" :key="n" :style="{ '--n': n }"></span>
      </div>
    </template>
  </VisualStage>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()

const nodes = computed(() => {
  const labels = tm('heroVisuals.api.nodes')
  return labels.map((label, i) => {
    const angle = (-90 + (360 / labels.length) * i) * (Math.PI / 180)
    return { label, x: Math.round(Math.cos(angle) * 150), y: Math.round(Math.sin(angle) * 150) }
  })
})
</script>
