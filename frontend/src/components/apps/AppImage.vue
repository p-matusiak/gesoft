<template>
  <img
    v-if="!failed"
    :src="src"
    :alt="alt"
    :class="imgClass"
    @error="failed = true"
  />
  <div
    v-else
    class="flex w-full flex-col items-center justify-center gap-2 border border-dashed border-gray-300 bg-gray-50 px-4 py-8 text-center text-gray-600"
    :class="frameClass"
    role="img"
    :aria-label="alt"
  >
    <p class="text-sm font-semibold text-gray-800">Brak pliku</p>
    <p class="text-xs break-all">{{ missingLabel }}</p>
  </div>
</template>

<script setup>
import { ref, watch } from 'vue'

const props = defineProps({
  src: {
    type: String,
    required: true
  },
  alt: {
    type: String,
    required: true
  },
  missingLabel: {
    type: String,
    required: true
  },
  frameClass: {
    type: String,
    default: 'aspect-[9/16]'
  },
  imgClass: {
    type: String,
    default: 'max-h-[75vh] max-w-full w-auto h-auto object-contain'
  }
})

const failed = ref(false)

watch(() => props.src, () => {
  failed.value = false
})
</script>
