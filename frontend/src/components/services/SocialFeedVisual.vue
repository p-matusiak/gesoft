<template>
  <div ref="root" class="sfv" :class="{ 'is-paused': paused }" aria-hidden="true">
    <div class="sfv-glow"></div>
    <div class="sfv-ring sfv-ring--a"></div>
    <div class="sfv-ring sfv-ring--b"></div>

    <div class="sfv-phone-wrap" v-tilt="{ max: 8, lift: 0, perspective: 1100 }">
      <div class="sfv-phone">
        <div class="sfv-notch"></div>
        <div class="sfv-screen">
          <div class="sfv-profile">
            <span class="sfv-avatar"></span>
            <span class="sfv-profile-name">{{ $t('socialVisual.brand') }}</span>
            <span class="sfv-live"></span>
          </div>
          <div class="sfv-feed">
            <div class="sfv-track">
              <article v-for="(post, i) in feed" :key="i" class="sfv-post">
                <header>
                  <span class="sfv-post-avatar" :style="{ background: post.avatar }"></span>
                  <span class="sfv-line w-16"></span>
                </header>
                <div class="sfv-media" :class="`sfv-media--${post.kind}`" :style="{ background: post.bg }">
                  <span v-if="post.kind === 'reel'" class="sfv-play"></span>
                  <span v-else-if="post.kind === 'sun'" class="sfv-sun"></span>
                  <template v-else>
                    <span class="sfv-bar" style="--h: 42%"></span>
                    <span class="sfv-bar" style="--h: 68%"></span>
                    <span class="sfv-bar" style="--h: 55%"></span>
                    <span class="sfv-bar" style="--h: 86%"></span>
                  </template>
                </div>
                <footer>
                  <svg viewBox="0 0 24 24" class="sfv-ico sfv-heart-ico" :class="{ 'is-liked': post.liked }"><path d="M12 21s-7.5-4.6-9.6-9.1C.9 8.6 2.9 5 6.4 5c2 0 3.3 1 4.1 2.2h3c.8-1.2 2.1-2.2 4.1-2.2 3.5 0 5.5 3.6 4 6.9C19.5 16.4 12 21 12 21z" transform="translate(0 -1)" /></svg>
                  <svg viewBox="0 0 24 24" class="sfv-ico"><path d="M4 5h16v11H8l-4 4V5z" /></svg>
                  <svg viewBox="0 0 24 24" class="sfv-ico"><path d="M4 12l16-8-6 16-2-6-8-2z" /></svg>
                  <span class="sfv-line w-10 ml-auto"></span>
                </footer>
              </article>
            </div>
          </div>
          <div class="sfv-hearts">
            <span v-for="n in 6" :key="n" class="sfv-float-heart" :style="{ '--i': n }">
              <svg viewBox="0 0 24 24"><path d="M12 21s-7.5-4.6-9.6-9.1C.9 8.6 2.9 5 6.4 5c2 0 3.3 1 4.1 2.2h3c.8-1.2 2.1-2.2 4.1-2.2 3.5 0 5.5 3.6 4 6.9C19.5 16.4 12 21 12 21z" /></svg>
            </span>
          </div>
        </div>
      </div>
    </div>

    <span
      v-for="(logo, i) in logos"
      :key="logo.slug"
      class="sfv-badge"
      :class="`sfv-badge--${i}`"
      :style="{ '--brand': logo.color }"
    >
      <svg viewBox="0 0 24 24"><path :d="logo.path" /></svg>
    </span>

    <div class="sfv-card sfv-cal">
      <p class="sfv-card-title">{{ $t('socialVisual.schedule') }}</p>
      <div class="sfv-cal-grid">
        <span v-for="n in 21" :key="n" :style="{ '--n': n }" :class="{ 'is-post': postDays.includes(n) }"></span>
      </div>
    </div>

    <div class="sfv-toasts">
      <div v-for="(toast, i) in toasts" :key="toast" class="sfv-toast" :style="{ '--t': i }">
        <span class="sfv-toast-dot"></span>{{ toast }}
      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, computed, onMounted, onBeforeUnmount } from 'vue'
import { useI18n } from 'vue-i18n'
import { vTilt } from '@/directives/tilt'
import socialLogos from '@/data/socialLogos.json'

/** Decorative hero illustration for the Marketing & Social Media page. Styles: assets/service-fx.css (.sfv*). */
const { tm } = useI18n()

const logos = socialLogos.logos
const toasts = computed(() => tm('socialVisual.toasts'))
const postDays = [2, 4, 6, 9, 11, 13, 16, 18, 20]

const posts = [
  { kind: 'reel', bg: 'linear-gradient(135deg, #ff3d2e, #e8197a 55%, #7b5cff)', avatar: 'linear-gradient(135deg, #ff3d2e, #7b5cff)', liked: true },
  { kind: 'chart', bg: 'linear-gradient(160deg, #1b1d33, #2a1f4d)', avatar: 'linear-gradient(135deg, #22d3ee, #7b5cff)' },
  { kind: 'sun', bg: 'linear-gradient(180deg, #ff8a5b, #e8197a 70%, #5b2a86)', avatar: 'linear-gradient(135deg, #fbbf24, #ff3d2e)', liked: true },
  { kind: 'chart', bg: 'linear-gradient(160deg, #10263a, #1d1b3a)', avatar: 'linear-gradient(135deg, #34d399, #0ea5e9)' }
]
// twice, so translating the track by -50% loops seamlessly
const feed = [...posts, ...posts]

const root = ref(null)
const paused = ref(false)
let io = null

onMounted(() => {
  io = new IntersectionObserver(([entry]) => { paused.value = !entry.isIntersecting })
  io.observe(root.value)
})

onBeforeUnmount(() => io?.disconnect())
</script>
