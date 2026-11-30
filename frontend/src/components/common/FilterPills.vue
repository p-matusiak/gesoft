<template>
  <div ref="root" class="fx-pills relative flex flex-wrap items-center justify-center gap-2" role="tablist">
    <span
      v-if="indicator"
      class="fx-pills-indicator"
      :style="indicator"
      aria-hidden="true"
    ></span>
    <component
      :is="item.to ? 'router-link' : 'button'"
      v-for="item in items"
      :key="item.id"
      :ref="(el) => setItemRef(item.id, el)"
      :to="item.to"
      :type="item.to ? undefined : 'button'"
      role="tab"
      class="relative z-[1] px-4 py-2 rounded-full text-sm font-medium border transition-colors"
      :class="pillClass(item)"
      :aria-selected="isActive(item) ? 'true' : 'false'"
      @click="!item.to && $emit('update:modelValue', item.id)"
    >
      {{ item.label }}
    </component>
  </div>
</template>

<script setup>
import { ref, watch, nextTick, onMounted, onBeforeUnmount } from 'vue'

const props = defineProps({
  items: {
    type: Array,
    required: true
  },
  modelValue: {
    type: String,
    default: 'all'
  }
})

defineEmits(['update:modelValue'])

const root = ref(null)
const itemEls = new Map()
// null until measured: the active pill keeps its own filled style as a no-JS / first-paint fallback
const indicator = ref(null)
let resizeObserver = null

const isActive = (item) => item.id === props.modelValue

const pillClass = (item) => {
  if (!isActive(item)) {
    return 'bg-white text-gray-700 border-gray-200 hover:border-brand-300 hover:text-brand-600'
  }
  return indicator.value
    ? 'fx-pill-active text-white border-transparent'
    : 'bg-brand-600 text-white border-brand-600'
}

const setItemRef = (id, el) => {
  const node = el?.$el ?? el
  if (node) {
    itemEls.set(id, node)
  } else {
    itemEls.delete(id)
  }
}

const measure = () => {
  const active = itemEls.get(props.modelValue)
  if (!active || !root.value) {
    indicator.value = null
    return
  }
  indicator.value = {
    width: `${active.offsetWidth}px`,
    height: `${active.offsetHeight}px`,
    transform: `translate(${active.offsetLeft}px, ${active.offsetTop}px)`
  }
}

watch(
  () => [props.modelValue, props.items.map((item) => item.label).join('|')],
  () => nextTick(measure)
)

onMounted(() => {
  nextTick(measure)
  // fonts loading or wrapping to a new row moves the pills
  resizeObserver = new ResizeObserver(() => measure())
  resizeObserver.observe(root.value)
})

onBeforeUnmount(() => resizeObserver?.disconnect())
</script>
