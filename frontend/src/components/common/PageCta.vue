<template>
  <section class="px-4 sm:px-6 lg:px-8 py-16 sm:py-24">
    <div class="gx-mesh gx-rv-page relative overflow-hidden max-w-7xl mx-auto rounded-[32px] border border-white/15 px-7 py-14 sm:px-14 sm:py-20">
      <div class="gx-grid-bg" style="-webkit-mask-image: radial-gradient(ellipse at center, #000, transparent 75%); mask-image: radial-gradient(ellipse at center, #000, transparent 75%)" aria-hidden="true"></div>
      <span v-for="spark in sparks" :key="spark.left" class="gx-spark" :style="spark" aria-hidden="true"></span>
      <div class="relative max-w-3xl">
      <h2 class="gx-h !text-white font-extrabold leading-[1.08] text-[clamp(30px,4vw,52px)] mb-5">{{ title }}</h2>
      <p v-if="subtitle" class="text-white/85 mb-9 text-lg sm:text-[19px]">{{ subtitle }}</p>
      <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
        <router-link
          :to="to"
          class="gx-btn-w"
        >
          {{ buttonLabel }}
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
        </router-link>
        <a v-if="phone" :href="`tel:${phoneHref}`" class="text-white font-medium hover:underline">
          {{ phone }}
        </a>
      </div>
      </div>
    </div>
  </section>
</template>

<script setup>
const sparks = [
  { left: '12%', bottom: '10%' },
  { left: '30%', bottom: '0', animationDelay: '1.5s' },
  { left: '58%', bottom: '5%', animationDelay: '3s' },
  { left: '76%', bottom: '0', animationDelay: '.8s' },
  { left: '90%', bottom: '12%', animationDelay: '2.2s' }
]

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
  phone: {
    type: String,
    default: ''
  },
  phoneHref: {
    type: String,
    default: '+48517123374'
  }
})
</script>
