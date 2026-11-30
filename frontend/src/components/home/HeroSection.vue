<template>
  <section class="relative isolate px-4 sm:px-6 lg:px-8 pt-28 sm:pt-32 lg:pt-36 pb-24 lg:pb-32" data-testid="hero">
    <div class="gx-orb gx-orb-1" aria-hidden="true"></div>
    <div class="gx-orb gx-orb-2" aria-hidden="true"></div>
    <div class="gx-orb gx-orb-3" aria-hidden="true"></div>
    <div class="gx-grid-bg" aria-hidden="true"></div>

    <div class="relative z-10 max-w-7xl mx-auto flex flex-wrap items-center gap-14">
      <!-- Copy -->
      <div class="flex-[1_1_520px] min-w-0">
        <div class="gx-badge gx-in gx-d1">
          <span class="gx-dot" aria-hidden="true"></span>
          <span>{{ $t('hero.badge') }}</span>
        </div>

        <h1 class="gx-h gx-in gx-d2 mt-6 mb-5 font-bold leading-[1.04] text-[clamp(38px,5.4vw,72px)]">
          <template v-if="titleParts.highlight">
            {{ titleParts.before }}<span class="gx-gt">{{ titleParts.highlight }}</span>{{ titleParts.after }}
          </template>
          <template v-else>{{ $t('hero.title') }}</template>
        </h1>

        <p class="gx-in gx-d3 gx-muted mb-8 max-w-xl text-lg sm:text-[19px] leading-relaxed">
          {{ $t('hero.subtitle') }}
        </p>

        <div class="gx-in gx-d4 flex flex-col sm:flex-row flex-wrap gap-3.5 mb-8">
          <router-link to="/kontakt" class="gx-btn">
            {{ $t('hero.cta') }}
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
          </router-link>
          <a href="#wspolpraca" class="gx-ghost">{{ $t('hero.ctaSecondary') }}</a>
        </div>

        <ul class="gx-in gx-d5 flex flex-wrap gap-x-6 gap-y-3 text-[15px] text-[#c9cde0]">
          <li v-for="item in $tm('hero.trust')" :key="item" class="flex items-center gap-2.5">
            <span class="gx-tick" aria-hidden="true">
              <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7" /></svg>
            </span>
            {{ item }}
          </li>
        </ul>

        <p class="gx-in gx-d6 mt-6 text-sm text-[#8f94ad]">{{ $t('hero.stackLine') }}</p>
      </div>

      <!-- Animated product visual (decorative) -->
      <div class="gx-in gx-d6 flex-[1_1_440px] min-w-0 relative h-[440px] sm:h-[520px] flex items-center justify-center" aria-hidden="true">
        <div class="gx-spin-ring gx-hide-sm" style="width: 560px; height: 560px"></div>
        <div class="gx-spin-ring gx-hide-sm" style="width: 420px; height: 420px; animation-direction: reverse; animation-duration: 28s"></div>

        <div class="gx-glass gx-tilt relative w-full max-w-[480px] rounded-[22px] p-5 shadow-[0_40px_120px_-30px_rgba(123,92,255,.55)]">
          <div class="flex items-center gap-[7px] mb-[18px]">
            <span class="w-2.5 h-2.5 rounded-full bg-[#ff5f57]"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-[#febc2e]"></span>
            <span class="w-2.5 h-2.5 rounded-full bg-[#28c840]"></span>
            <span class="ml-3 flex-1 h-[22px] rounded-[7px] bg-white/5 text-[11px] text-[#9ea3bd] flex items-center pl-2.5">{{ $t('hero.mock.url') }}</span>
          </div>
          <div class="grid grid-cols-3 gap-2.5 mb-3.5">
            <div class="p-3 rounded-xl bg-white/5">
              <div class="text-[11px] text-[#9ea3bd] mb-2">{{ $t('hero.mock.orders') }}</div>
              <div class="h-2 rounded bg-white/25 w-3/4"></div>
            </div>
            <div class="p-3 rounded-xl bg-white/5">
              <div class="text-[11px] text-[#9ea3bd] mb-2">{{ $t('hero.mock.invoices') }}</div>
              <div class="h-2 rounded bg-white/25 w-1/2"></div>
            </div>
            <div class="p-3 rounded-xl" style="background: linear-gradient(135deg, var(--gx-a), var(--gx-c))">
              <div class="text-[11px] text-white/80 mb-2">{{ $t('hero.mock.bookings') }}</div>
              <div class="h-2 rounded bg-white/60 w-2/3"></div>
            </div>
          </div>
          <div class="p-3.5 rounded-[14px] bg-white/[.04] mb-3">
            <svg viewBox="0 0 400 110" width="100%" height="110">
              <defs>
                <linearGradient id="gx-line-grad" x1="0" x2="1">
                  <stop offset="0" stop-color="#ff3d2e" />
                  <stop offset=".5" stop-color="#e8197a" />
                  <stop offset="1" stop-color="#7b5cff" />
                </linearGradient>
              </defs>
              <path class="gx-draw" d="M0 90 C40 80 60 40 100 50 S160 95 200 60 S270 10 310 30 S370 50 400 15" fill="none" stroke="url(#gx-line-grad)" stroke-width="3.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="flex items-end gap-2 h-[90px] px-1">
            <span v-for="(h, i) in bars" :key="i" class="gx-bar" :style="{ height: h + '%' }"></span>
          </div>
        </div>

        <div class="gx-chip gx-glass gx-fl1" style="top: 24px; left: 0"><span class="gx-mq-dot"></span>Laravel 12</div>
        <div class="gx-chip gx-glass gx-fl2" style="top: 84px; right: 0"><span class="gx-mq-dot"></span>Vue 3</div>
        <div class="gx-chip gx-glass gx-fl3" style="bottom: 36px; left: 12px">
          <span class="gx-tick"><svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7" /></svg></span>
          {{ $t('hero.mock.toast') }}
        </div>
        <div class="gx-chip gx-glass gx-fl1 gx-hide-sm" style="bottom: 96px; right: 0"><span class="gx-mq-dot"></span>Kotlin · Android</div>
      </div>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'

const { t, locale } = useI18n()

const bars = [60, 85, 50, 100, 70, 90, 65]

// Highlight the key phrase of the H1 with the animated gradient, without changing its text.
const HIGHLIGHTS = { pl: 'aplikacje webowe', en: 'web applications' }

const titleParts = computed(() => {
  const title = t('hero.title')
  const phrase = HIGHLIGHTS[locale.value]
  const index = phrase ? title.indexOf(phrase) : -1
  if (index === -1) {
    return { highlight: '' }
  }
  return {
    before: title.slice(0, index),
    highlight: phrase,
    after: title.slice(index + phrase.length)
  }
})
</script>
