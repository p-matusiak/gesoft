<template>
  <div class="gx-root">
    <HeroSection />

    <!-- Technology marquee -->
    <section :aria-label="$t('home.techAria')" class="relative border-y border-white/[.07] bg-white/[.015] py-7">
      <div class="gx-mq">
        <div class="gx-mq-track">
          <span v-for="(tech, i) in marqueeItems" :key="i" class="gx-mq-item" :aria-hidden="i >= techStack.length ? 'true' : null">
            <span class="gx-mq-dot" aria-hidden="true"></span>{{ tech }}
          </span>
        </div>
      </div>
    </section>

    <!-- Facts -->
    <section class="px-4 sm:px-6 lg:px-8 pt-24 pb-6">
      <ul class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-3 gap-10">
        <li v-for="fact in facts" :key="fact.label" class="gx-rv text-center">
          <div class="gx-h gx-gt text-6xl lg:text-[76px] font-extrabold leading-none">
            <span class="gx-num" :style="{ '--gx-t': fact.value }"><span class="gx-num-static">{{ fact.value }}</span></span>{{ fact.suffix }}
          </div>
          <p class="gx-muted mt-3">{{ fact.label }}</p>
        </li>
      </ul>
    </section>

    <!-- Services bento -->
    <section class="px-4 sm:px-6 lg:px-8 py-24">
      <div class="max-w-7xl mx-auto">
        <div class="gx-rv max-w-2xl mb-14">
          <div class="gx-kicker">{{ $t('home.services.kicker') }}</div>
          <h2 class="gx-h text-4xl lg:text-[52px] leading-[1.1] font-bold mb-4">
            {{ $t('home.services.title') }} <span class="gx-gt">{{ $t('home.services.titleHighlight') }}</span>
          </h2>
          <p class="gx-muted text-lg">{{ $t('home.services.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
          <router-link
            v-for="(item, index) in serviceLinks"
            :key="item.slug"
            :to="'/uslugi/' + item.slug"
            class="gx-card gx-rv p-7 sm:p-8 flex flex-col gap-3"
            :class="{ 'md:col-span-2 md:flex-row md:items-center md:gap-8': index === 0 }"
            data-testid="service-card"
          >
            <div class="flex-1 min-w-0 flex flex-col gap-3">
              <div class="gx-ico mb-2" aria-hidden="true">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" v-html="iconFor(item.slug)"></svg>
              </div>
              <h3 class="gx-h font-bold" :class="index === 0 ? 'text-2xl sm:text-[26px]' : 'text-xl'">{{ item.navLabel }}</h3>
              <p class="gx-muted text-[15px] leading-relaxed gx-clamp-3">{{ item.lead }}</p>
              <span class="mt-auto pt-2 inline-flex items-center gap-2 font-semibold text-white">
                {{ $t('home.services.more') }}
                <svg class="gx-arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
              </span>
            </div>
            <div
              v-if="index === 0"
              class="gx-hide-sm hidden md:block flex-1 min-w-0 h-[200px] rounded-2xl relative overflow-hidden border border-white/10"
              style="background: linear-gradient(135deg, rgba(255, 61, 46, .25), rgba(123, 92, 255, .25))"
              aria-hidden="true"
            >
              <div class="absolute left-[18px] right-[18px] bottom-[18px] flex items-end gap-2 h-[120px]">
                <span v-for="(h, i) in [40, 70, 55, 95, 75, 60]" :key="i" class="gx-bar" :style="{ height: h + '%' }"></span>
              </div>
            </div>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Process -->
    <section
      id="wspolpraca"
      class="relative px-4 sm:px-6 lg:px-8 py-24 lg:py-28 scroll-mt-24"
      style="background: linear-gradient(180deg, transparent, rgba(123, 92, 255, .07) 40%, rgba(232, 25, 122, .06) 70%, transparent)"
    >
      <div class="max-w-7xl mx-auto">
        <div class="gx-rv text-center max-w-2xl mx-auto mb-16">
          <div class="gx-kicker" style="color: #b9a8ff">{{ $t('home.process.kicker') }}</div>
          <h2 class="gx-h text-4xl lg:text-[52px] leading-[1.1] font-bold mb-4">{{ $t('home.process.title') }}</h2>
          <p class="gx-muted text-lg">{{ $t('home.process.subtitle') }}</p>
        </div>

        <div class="gx-flow hidden md:block mx-[16%] -mb-8" aria-hidden="true"></div>
        <ol class="grid grid-cols-1 md:grid-cols-3 gap-7">
          <li v-for="(step, index) in processSteps" :key="index" class="gx-rv flex flex-col items-center text-center gap-5">
            <div class="gx-step-n">{{ String(index + 1).padStart(2, '0') }}</div>
            <div class="gx-glass rounded-[20px] p-7 h-full">
              <h3 class="gx-h text-xl font-bold mb-2.5">{{ step.title }}</h3>
              <p class="gx-muted text-[15px] leading-relaxed">{{ step.description }}</p>
            </div>
          </li>
        </ol>
      </div>
    </section>

    <!-- Inspirations -->
    <section class="px-4 sm:px-6 lg:px-8 py-24 lg:py-28">
      <div class="max-w-7xl mx-auto">
        <div class="gx-rv flex flex-wrap justify-between items-end gap-6 mb-12">
          <div class="max-w-2xl">
            <div class="gx-kicker" style="color: #ff8ab8">{{ $t('home.work.kicker') }}</div>
            <h2 class="gx-h text-4xl lg:text-[52px] leading-[1.1] font-bold mb-3.5">{{ $t('home.work.title') }}</h2>
            <p class="gx-muted">{{ $t('home.work.subtitle') }}</p>
          </div>
          <router-link to="/portfolio" class="gx-ghost">{{ $t('home.work.viewAll') }}</router-link>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
          <router-link
            v-for="project in featuredProjects"
            :key="project.key"
            :to="'/portfolio/' + project.key"
            class="gx-card gx-rv p-3.5"
          >
            <div class="gx-thumb">
              <img :src="project.image" :alt="project.title" loading="lazy" width="800" height="460" />
            </div>
            <div class="px-2.5 pt-5 pb-2.5">
              <div class="text-xs font-semibold uppercase tracking-[.1em] mb-1.5 text-[#ff8a7f]">{{ project.categoryLabel }}</div>
              <h3 class="gx-h text-xl font-bold mb-1.5">{{ project.title }}</h3>
              <p class="gx-muted text-[15px] leading-relaxed gx-clamp-3">{{ project.description }}</p>
            </div>
          </router-link>
        </div>
      </div>
    </section>

    <!-- Pricing -->
    <section class="relative isolate px-4 sm:px-6 lg:px-8 py-24 lg:py-28">
      <div
        class="gx-orb"
        style="width: 700px; height: 700px; left: 50%; top: 20%; margin-left: -350px; background: radial-gradient(circle, var(--gx-c), transparent 65%); opacity: .25"
        aria-hidden="true"
      ></div>
      <div class="relative max-w-7xl mx-auto">
        <div class="gx-rv text-center max-w-2xl mx-auto mb-16">
          <h2 class="gx-h text-4xl lg:text-[52px] leading-[1.1] font-bold mb-4">
            {{ $t('packages.title') }} <span class="gx-gt">{{ $t('packages.titleHighlight') }}</span>
          </h2>
          <p class="gx-muted text-lg">{{ $t('packages.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 lg:gap-6 items-center">
          <div class="gx-card gx-rv p-9">
            <PackageBody name="starter" />
            <router-link to="/kontakt" class="gx-ghost w-full">{{ $t('packages.starter.cta') }}</router-link>
          </div>

          <div class="gx-rv relative" data-testid="featured-package">
            <div class="gx-ring-glow" aria-hidden="true"></div>
            <div class="gx-ring">
              <div class="relative rounded-[25px] px-9 py-11" style="background: linear-gradient(170deg, #161227, #0b0b16)">
                <span
                  class="absolute -top-px right-7 -translate-y-1/2 px-3.5 py-1.5 rounded-full text-xs font-bold text-white"
                  style="background: linear-gradient(90deg, var(--gx-a), var(--gx-b), var(--gx-c)); box-shadow: 0 8px 24px -6px var(--gx-b)"
                >{{ $t('packages.popular') }}</span>
                <PackageBody name="business" featured />
                <router-link to="/kontakt" class="gx-btn w-full">{{ $t('packages.business.cta') }}</router-link>
              </div>
            </div>
          </div>

          <div class="gx-card gx-rv p-9">
            <PackageBody name="enterprise" />
            <router-link to="/kontakt" class="gx-ghost w-full">{{ $t('packages.enterprise.cta') }}</router-link>
          </div>
        </div>

        <p class="text-center mt-9 text-sm text-[#8f94ad]">{{ $t('packages.note') }}</p>

        <ul class="mt-16 grid grid-cols-1 md:grid-cols-3 gap-6">
          <li v-for="item in promiseItems" :key="item.title" class="gx-glass gx-rv rounded-[20px] p-7">
            <h3 class="gx-h text-lg font-bold mb-2">{{ item.title }}</h3>
            <p class="gx-muted text-[15px] leading-relaxed">{{ item.description }}</p>
          </li>
        </ul>
      </div>
    </section>

    <!-- CTA -->
    <section class="px-4 sm:px-6 lg:px-8 pt-6 pb-24 lg:pb-28">
      <div class="gx-mesh gx-rv relative overflow-hidden max-w-7xl mx-auto rounded-[32px] border border-white/15 px-7 py-14 sm:px-14 sm:py-20 lg:px-20 lg:py-24">
        <div class="gx-grid-bg" style="-webkit-mask-image: radial-gradient(ellipse at center, #000, transparent 75%); mask-image: radial-gradient(ellipse at center, #000, transparent 75%)" aria-hidden="true"></div>
        <span v-for="spark in sparks" :key="spark.left" class="gx-spark" :style="spark" aria-hidden="true"></span>
        <div class="relative max-w-3xl">
          <h2 class="gx-h text-[34px] sm:text-5xl lg:text-6xl leading-[1.05] font-extrabold mb-5 !text-white">{{ $t('home.cta.title') }}</h2>
          <p class="text-lg sm:text-[19px] text-white/85 mb-9">{{ $t('home.cta.subtitle') }}</p>
          <div class="flex flex-wrap items-center gap-6">
            <router-link to="/kontakt" class="gx-btn-w">
              {{ $t('home.cta.button') }}
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M5 12h14M13 6l6 6-6 6" /></svg>
            </router-link>
            <a href="tel:+48517123374" class="text-white font-medium hover:underline">{{ $t('home.cta.phone') }}</a>
          </div>
        </div>
      </div>
    </section>
  </div>
</template>

<script setup>
import { computed, defineComponent, h } from 'vue'
import { useI18n } from 'vue-i18n'
import HeroSection from '@/components/home/HeroSection.vue'
import { getProjectsByKeys } from '@/data/projects'
import { serviceList } from '@/data/services'

const FEATURED_KEYS = ['restaurant', 'invoicing', 'transport']

const { t, tm, locale } = useI18n()

const categoryLabelKeys = {
  mobile: 'portfolio.filters.mobile',
  website: 'portfolio.filters.websites',
  webapp: 'portfolio.filters.webapps',
  ecommerce: 'portfolio.filters.ecommerce',
  crm: 'portfolio.filters.crm'
}

const techStack = ['Laravel', 'Vue.js', 'PHP', 'MySQL', 'PostgreSQL', 'Kotlin', 'Android', 'REST API', 'Docker', 'Tailwind CSS']
// Rendered twice so the CSS marquee can loop seamlessly (second copy is aria-hidden).
const marqueeItems = [...techStack, ...techStack]

const sparks = [
  { left: '12%', bottom: '10%' },
  { left: '28%', bottom: '0', animationDelay: '1.5s' },
  { left: '55%', bottom: '5%', animationDelay: '3s' },
  { left: '72%', bottom: '0', animationDelay: '.8s' },
  { left: '88%', bottom: '12%', animationDelay: '2.2s' }
]

const SERVICE_ICONS = {
  'aplikacje-webowe': '<rect x="3" y="4" width="18" height="14" rx="2"/><path d="M3 9h18M8 21h8"/>',
  'oprogramowanie-na-zamowienie': '<path d="M8 3H5a2 2 0 0 0-2 2v3M16 3h3a2 2 0 0 1 2 2v3M8 21H5a2 2 0 0 1-2-2v-3M16 21h3a2 2 0 0 0 2-2v-3"/><circle cx="12" cy="12" r="3"/>',
  'aplikacje-android': '<rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2"/>',
  'laravel-vue': '<path d="M8 6l-6 6 6 6M16 6l6 6-6 6"/>',
  'integracje-api': '<path d="M17 3l4 4-4 4M3 7h18M7 21l-4-4 4-4M21 17H3"/>',
  'systemy-b2b': '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20c.8-3.5 3.4-5.5 6.5-5.5s5.7 2 6.5 5.5M16 4.5a3.5 3.5 0 0 1 0 7M18.5 14.8c1.7.8 2.7 2.6 3 5.2"/>',
  'strony-internetowe': '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.7 3.8 9s-1.3 6.3-3.8 9c-2.5-2.7-3.8-5.7-3.8-9S9.5 5.7 12 3z"/>'
}
const iconFor = (slug) => SERVICE_ICONS[slug] || SERVICE_ICONS['aplikacje-webowe']

// Shared body of a pricing card: name, description, price, feature list.
const PackageBody = defineComponent({
  props: { name: { type: String, required: true }, featured: Boolean },
  setup(props) {
    return () => {
      const key = `packages.${props.name}`
      const currency = t(`${key}.currency`)
      const check = h('span', { class: 'gx-tick mt-0.5', 'aria-hidden': 'true' }, [
        h('svg', { width: 11, height: 11, viewBox: '0 0 24 24', fill: 'none', stroke: '#fff', 'stroke-width': 3.5, 'stroke-linecap': 'round', 'stroke-linejoin': 'round' }, [
          h('path', { d: 'M5 13l4 4L19 7' })
        ])
      ])
      return [
        h('h3', { class: 'gx-h text-[22px] font-bold mb-1.5' }, t(`${key}.name`)),
        h('p', { class: 'gx-muted text-[15px] mb-6' }, t(`${key}.description`)),
        h('div', { class: 'mb-7' }, [
          h('span', {
            class: ['gx-h font-bold', props.featured ? 'gx-gt text-5xl font-extrabold' : currency ? 'text-[40px]' : 'text-3xl']
          }, t(`${key}.price`)),
          currency ? h('span', { class: 'gx-muted ml-1.5' }, currency) : null
        ]),
        h('ul', { class: ['flex flex-col gap-3 mb-8 text-[15px]', props.featured ? 'text-[#e4e6f2]' : 'text-[#c9cde0]'] },
          tm(`${key}.features`).map((feature, i) => h('li', { key: i, class: 'flex items-start gap-2.5' }, [check, feature]))
        )
      ]
    }
  }
})

const featuredProjects = computed(() => {
  return getProjectsByKeys(FEATURED_KEYS).map((project) => ({
    ...project,
    title: t(`portfolio.projects.${project.key}.title`),
    description: t(`portfolio.projects.${project.key}.description`),
    categoryLabel: t(categoryLabelKeys[project.category] || 'portfolio.filters.all')
  }))
})

const facts = computed(() => tm('home.facts'))
const processSteps = computed(() => tm('home.process.steps'))
const promiseItems = computed(() => tm('home.promises'))
const serviceLinks = computed(() => serviceList(locale.value))
</script>
