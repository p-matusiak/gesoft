<template>
  <div
    ref="root"
    class="pm"
    :class="{ 'pm-float': float, 'pm-land': landscape, 'is-playing': playing }"
    :style="{ '--pm-ratio': ratio, '--pm-delay': `${delay}s`, '--pm-int': `${interval}ms` }"
  >
    <div class="pm-glow" aria-hidden="true"></div>
    <div class="pm-body">
      <span class="pm-key pm-key-1" aria-hidden="true"></span>
      <span class="pm-key pm-key-2" aria-hidden="true"></span>
      <div class="pm-screen">
        <template v-for="(shot, i) in screens" :key="shot.src">
          <img
            v-if="seen[i]"
            :src="shot.src"
            :alt="shot.alt || ''"
            class="pm-shot"
            :class="{ 'is-on': i === active, 'is-off': i === prev }"
            :loading="priority && i === active ? 'eager' : 'lazy'"
            decoding="async"
            @load="onLoad($event)"
          />
        </template>
        <span class="pm-cam" aria-hidden="true"></span>
        <transition name="pm-toast">
          <div v-if="toast" class="pm-toast" aria-hidden="true">
            <img v-if="icon" :src="icon" alt="" class="pm-toast-ico" />
            <div class="min-w-0">
              <p class="pm-toast-app">{{ appName }}</p>
              <p class="pm-toast-txt">{{ toast }}</p>
            </div>
          </div>
        </transition>
        <span v-if="tap" :key="tapKey" class="pm-tap" :style="tap" aria-hidden="true"></span>
        <span class="pm-glare" aria-hidden="true"></span>
      </div>
    </div>
    <div v-if="dots && screens.length > 1" class="pm-dots">
      <button
        v-for="(shot, i) in screens"
        :key="`dot-${i}`"
        type="button"
        class="pm-dot"
        :class="{ on: i === active }"
        :aria-label="`Ekran ${i + 1} z ${screens.length}`"
        :aria-current="i === active ? 'true' : undefined"
        @click="go(i)"
      >
        <span :key="`${i}-${active}-${runKey}`" class="pm-dot-fill"></span>
      </button>
    </div>
  </div>
</template>

<script setup>
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'

// Phone (or tablet) frame that plays real app screenshots like a live device:
// slides between screens, simulates taps, drops in notifications and glints.
const props = defineProps({
  screens: { type: Array, required: true }, // [{ src, alt }]
  interval: { type: Number, default: 3800 },
  delay: { type: Number, default: 0 },
  start: { type: Number, default: 0 },
  float: { type: Boolean, default: true },
  dots: { type: Boolean, default: false },
  autoplay: { type: Boolean, default: true },
  landscape: { type: Boolean, default: false },
  priority: { type: Boolean, default: false },
  toasts: { type: Array, default: () => [] },
  icon: { type: String, default: '' },
  appName: { type: String, default: '' },
  modelValue: { type: Number, default: null }
})
const emit = defineEmits(['update:modelValue'])

const count = props.screens.length
const active = ref((props.modelValue ?? props.start) % Math.max(count, 1))
const prev = ref(-1)
const seen = ref(props.screens.map((_, i) => i === active.value || i === (active.value + 1) % count))
const ratio = ref(props.landscape ? '16 / 9' : '9 / 19')
let ratioSet = false

const root = ref(null)
const visible = ref(false)
const reduced = ref(false)
const tap = ref(null)
const tapKey = ref(0)
const toast = ref('')
const runKey = ref(0)

const playing = computed(() => props.autoplay && visible.value && !reduced.value && count > 1)

// Spots a thumb would plausibly hit, cycled per screen
const TAPS = [[50, 84], [76, 34], [32, 58], [62, 70], [44, 26], [70, 52]]
let timers = []
let toastTimers = []
let cycles = 0
let toastIdx = 0

function clear() {
  timers.forEach(clearTimeout)
  timers = []
}

function onLoad(e) {
  if (ratioSet) return
  const { naturalWidth: w, naturalHeight: h } = e.target
  if (w && h) {
    ratio.value = `${w} / ${h}`
    ratioSet = true
  }
}

function showToast() {
  if (!props.toasts.length) return
  toast.value = props.toasts[toastIdx++ % props.toasts.length]
  toastTimers.push(setTimeout(() => { toast.value = '' }, 2600))
}

function go(i) {
  if (i === active.value) return
  prev.value = active.value
  active.value = i
  seen.value[i] = true
  seen.value[(i + 1) % count] = true
  emit('update:modelValue', i)
}

function schedule() {
  clear()
  runKey.value++
  if (!playing.value) return
  timers.push(setTimeout(() => {
    const [x, y] = TAPS[(active.value + props.start) % TAPS.length]
    tap.value = { left: `${x}%`, top: `${y}%` }
    tapKey.value++
  }, props.interval - 650))
  timers.push(setTimeout(() => {
    tap.value = null
    go((active.value + 1) % count)
    // Separate list: the active-watch reschedule clears `timers` right after this
    if (++cycles % 2 === 1) toastTimers.push(setTimeout(showToast, 900))
  }, props.interval))
}

watch(playing, schedule)
watch(active, schedule)
watch(() => props.modelValue, (v) => { if (v != null) go(v % count) })

let io
let mq
const onMq = () => { reduced.value = mq.matches }
onMounted(() => {
  mq = window.matchMedia('(prefers-reduced-motion: reduce)')
  onMq()
  mq.addEventListener?.('change', onMq)
  io = new IntersectionObserver(([entry]) => { visible.value = entry.isIntersecting }, { threshold: 0.25 })
  io.observe(root.value)
})
onBeforeUnmount(() => {
  clear()
  toastTimers.forEach(clearTimeout)
  io?.disconnect()
  mq?.removeEventListener?.('change', onMq)
})
</script>

<style scoped>
.pm {
  position: relative;
  container-type: inline-size;
}
.pm-float {
  animation: pm-float 7s ease-in-out var(--pm-delay) infinite;
}
@keyframes pm-float {
  0%, 100% { translate: 0 0; }
  50% { translate: 0 -14px; }
}

.pm-glow {
  position: absolute;
  inset: 10% -18% 0;
  z-index: 0;
  background: radial-gradient(closest-side, rgba(232, 25, 122, 0.5), rgba(123, 92, 255, 0.28) 55%, transparent);
  filter: blur(36px);
  animation: pm-pulse 6s ease-in-out var(--pm-delay) infinite;
  pointer-events: none;
}
@keyframes pm-pulse {
  0%, 100% { opacity: 0.55; scale: 0.92; }
  50% { opacity: 1; scale: 1.05; }
}

.pm-body {
  position: relative;
  z-index: 1;
  padding: 3.4cqw;
  border-radius: 15cqw;
  background: linear-gradient(150deg, #34374c 0%, #10111b 38%, #0a0b13 62%, #262839 100%);
  box-shadow:
    inset 0 0 0 1.5px rgba(255, 255, 255, 0.16),
    inset 0 0 0 0.9cqw #05060b,
    0 50px 90px -30px rgba(0, 0, 0, 0.9),
    0 30px 60px -30px rgba(232, 25, 122, 0.35);
}
.pm-key {
  position: absolute;
  right: -0.9cqw;
  width: 1.2cqw;
  border-radius: 0 4px 4px 0;
  background: linear-gradient(90deg, #1a1c28, #3a3d52);
}
.pm-key-1 { top: 20%; height: 9%; }
.pm-key-2 { top: 33%; height: 15%; }

.pm-screen {
  position: relative;
  overflow: hidden;
  aspect-ratio: var(--pm-ratio);
  border-radius: 12cqw;
  background: #05060b;
  isolation: isolate;
}
.pm-shot {
  position: absolute;
  inset: 0;
  width: 100%;
  height: 100%;
  object-fit: cover;
  object-position: top;
  opacity: 0;
  transform: translateX(18%) scale(0.92);
  filter: blur(6px);
  transition: opacity 0.7s ease, transform 0.9s cubic-bezier(0.2, 0.8, 0.2, 1), filter 0.7s ease;
}
.pm-shot.is-off {
  transform: translateX(-18%) scale(0.92);
}
.pm-shot.is-on {
  z-index: 1;
  opacity: 1;
  transform: none;
  filter: none;
}
.is-playing .pm-shot.is-on {
  animation: pm-kb var(--pm-int) ease-out both;
}
@keyframes pm-kb {
  from { scale: 1; }
  to { scale: 1.05; }
}

.pm-cam {
  position: absolute;
  z-index: 5;
  top: 2.6cqw;
  left: 50%;
  width: 4cqw;
  height: 4cqw;
  margin-left: -2cqw;
  border-radius: 50%;
  background: radial-gradient(circle at 35% 35%, #2b3350, #05060b 60%);
  box-shadow: 0 0 0 0.6cqw rgba(5, 6, 11, 0.9);
}

.pm-glare {
  position: absolute;
  inset: 0;
  z-index: 4;
  pointer-events: none;
  background:
    linear-gradient(115deg, transparent 38%, rgba(255, 255, 255, 0.16) 48%, transparent 58%) 160% 0 / 260% 100% no-repeat,
    linear-gradient(165deg, rgba(255, 255, 255, 0.07), transparent 32%);
  animation: pm-glare 8s ease-in-out var(--pm-delay) infinite;
}
@keyframes pm-glare {
  0%, 55% { background-position: 160% 0, 0 0; }
  85%, 100% { background-position: -60% 0, 0 0; }
}

.pm-tap {
  position: absolute;
  z-index: 6;
  width: 16cqw;
  height: 16cqw;
  margin: -8cqw 0 0 -8cqw;
  border-radius: 50%;
  background: radial-gradient(circle, rgba(255, 255, 255, 0.55), rgba(255, 255, 255, 0.15) 60%, transparent 70%);
  box-shadow: 0 0 0 2px rgba(255, 255, 255, 0.55);
  animation: pm-tap 0.75s ease-out forwards;
  pointer-events: none;
}
@keyframes pm-tap {
  0% { opacity: 0; scale: 0.3; }
  35% { opacity: 1; scale: 0.6; }
  100% { opacity: 0; scale: 1.7; }
}

.pm-toast {
  position: absolute;
  z-index: 6;
  top: 8cqw;
  left: 5cqw;
  right: 5cqw;
  display: flex;
  align-items: center;
  gap: 3cqw;
  padding: 3.2cqw 3.6cqw;
  border-radius: 5.5cqw;
  background: rgba(18, 20, 32, 0.86);
  backdrop-filter: blur(12px);
  -webkit-backdrop-filter: blur(12px);
  border: 1px solid rgba(255, 255, 255, 0.14);
  box-shadow: 0 14px 30px -10px rgba(0, 0, 0, 0.7);
  color: #fff;
  text-align: left;
}
.pm-toast-ico {
  width: 10cqw;
  height: 10cqw;
  border-radius: 2.6cqw;
  flex-shrink: 0;
}
.pm-toast-app {
  font-size: max(8px, 3.6cqw);
  line-height: 1.2;
  color: #a9aec8;
}
.pm-toast-txt {
  font-size: max(9px, 4.4cqw);
  line-height: 1.25;
  font-weight: 600;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}
.pm-toast-enter-active { transition: transform 0.55s cubic-bezier(0.2, 1.2, 0.3, 1), opacity 0.4s ease; }
.pm-toast-leave-active { transition: transform 0.4s ease-in, opacity 0.4s ease-in; }
.pm-toast-enter-from,
.pm-toast-leave-to { transform: translateY(-160%); opacity: 0; }

/* Tablet / landscape screens */
.pm-land .pm-body { padding: 1.8cqw; border-radius: 4.5cqw; }
.pm-land .pm-screen { border-radius: 3cqw; }
.pm-land .pm-cam { top: 50%; left: 0.6cqw; width: 1.4cqw; height: 1.4cqw; margin: -0.7cqw 0 0; }
.pm-land .pm-key { display: none; }
.pm-land .pm-glow { inset: 0 -6% -6%; }

.pm-dots {
  position: relative;
  z-index: 2;
  display: flex;
  justify-content: center;
  gap: 8px;
  margin-top: 22px;
}
.pm-dot {
  position: relative;
  width: 22px;
  height: 5px;
  border-radius: 9px;
  background: rgba(255, 255, 255, 0.18);
  overflow: hidden;
  transition: width 0.35s ease, background 0.35s ease;
}
.pm-dot::before {
  content: '';
  position: absolute;
  inset: -12px -3px;
}
.pm-dot.on { width: 44px; }
.pm-dot-fill {
  position: absolute;
  inset: 0;
  border-radius: inherit;
  background: linear-gradient(90deg, #ff3d2e, #e8197a, #7b5cff);
  transform-origin: left;
  transform: scaleX(0);
}
.pm-dot.on .pm-dot-fill { transform: scaleX(1); }
.is-playing .pm-dot.on .pm-dot-fill { animation: pm-prog var(--pm-int) linear both; }
@keyframes pm-prog {
  from { transform: scaleX(0); }
  to { transform: scaleX(1); }
}

@media (prefers-reduced-motion: reduce) {
  .pm, .pm-glow, .pm-glare, .pm-shot, .pm-tap, .pm-dot-fill { animation: none !important; transition: none !important; }
}
</style>
