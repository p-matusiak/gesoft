<template>
  <section class="px-4 sm:px-6 lg:px-8" :class="variant === 'brand' ? 'pb-10' : 'py-16 sm:py-24'">
    <div
      class="gx-mesh gx-rv-page relative overflow-hidden mx-auto rounded-[28px] border border-white/15 text-center"
      :class="variant === 'brand' ? 'max-w-7xl px-7 py-12 sm:px-12' : 'max-w-5xl px-7 py-14 sm:px-14 sm:py-20'"
    >
      <div class="gx-grid-bg" style="-webkit-mask-image: radial-gradient(ellipse at center, #000, transparent 75%); mask-image: radial-gradient(ellipse at center, #000, transparent 75%)" aria-hidden="true"></div>
      <div class="relative">
        <h2 class="gx-h !text-white font-extrabold leading-[1.08] mb-4" :class="variant === 'brand' ? 'text-2xl sm:text-4xl' : 'text-[clamp(30px,4vw,48px)]'">
          {{ title }}
        </h2>
        <p v-if="subtitle" class="text-white/85 mb-8 max-w-2xl mx-auto text-lg">
          {{ subtitle }}
        </p>
        <router-link :to="to" class="gx-btn-w">
          {{ buttonLabel }}
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </router-link>
      </div>
    </div>
  </section>
</template>

<script setup>
defineProps({
  title: {
    type: String,
    required: true
  },
  subtitle: {
    type: String,
    default: ''
  },
  buttonLabel: {
    type: String,
    required: true
  },
  to: {
    type: String,
    default: '/kontakt'
  },
  variant: {
    type: String,
    default: 'dark'
  }
})
</script>
