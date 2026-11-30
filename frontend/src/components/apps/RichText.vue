<template>
  <span>
    <template v-for="(part, index) in parts" :key="index">
      <router-link
        v-if="part.internal"
        :to="part.internal"
        class="text-brand-600 underline underline-offset-2 hover:text-brand-700"
      >
        {{ part.value }}
      </router-link>
      <a
        v-else-if="part.href"
        :href="part.href"
        class="text-brand-600 underline underline-offset-2 hover:text-brand-700"
        :target="part.external ? '_blank' : undefined"
        :rel="part.external ? 'noopener noreferrer' : undefined"
      >
        {{ part.value }}
      </a>
      <template v-else>{{ part.value }}</template>
    </template>
  </span>
</template>

<script setup>
import { computed } from 'vue'

const props = defineProps({
  text: {
    type: String,
    default: ''
  }
})

const pattern = /(https?:\/\/[^\s]+|[A-Za-z0-9._%+-]+@[A-Za-z0-9.-]+\.[A-Za-z]{2,})/g

const parts = computed(() => {
  const text = props.text || ''
  const result = []
  let last = 0

  for (const match of text.matchAll(pattern)) {
    const index = match.index ?? 0
    if (index > last) {
      result.push({ value: text.slice(last, index) })
    }

    const value = match[0]
    if (value.startsWith('http')) {
      const site = value.match(/^https?:\/\/gesoft\.pl(\/[^?#]*)?/)
      result.push(site
        ? { value, internal: site[1] || '/' }
        : { value, href: value, external: true })
    } else {
      result.push({ value, href: `mailto:${value}` })
    }

    last = index + value.length
  }

  if (last < text.length) {
    result.push({ value: text.slice(last) })
  }

  return result
})
</script>
