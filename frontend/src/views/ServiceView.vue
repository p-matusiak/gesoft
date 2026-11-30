<template>
  <div class="svc pt-12 sm:pt-14 lg:pt-16">
    <template v-if="service">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
          <ol class="flex flex-wrap items-center gap-2">
            <li>
              <router-link to="/uslugi" class="hover:text-brand-600">{{ $t('nav.services') }}</router-link>
            </li>
            <li aria-hidden="true">/</li>
            <li class="text-gray-900 font-medium">{{ service.navLabel }}</li>
          </ol>
        </nav>

        <article :key="service.slug" class="pb-16">
          <header
            class="grid gap-6 lg:gap-14 items-center mb-14 lg:mb-20"
            :class="{ 'lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)]': service.heroVisual }"
          >
            <div class="svc-hero-in" :class="{ 'max-w-3xl': !service.heroVisual }">
              <h1 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-900 mb-5 leading-tight" style="--i: 0">
                <template v-for="(word, w) in h1Words" :key="w">
                  <span class="svc-h1-word"><span :style="{ '--w': w }">{{ word }}</span></span>{{ w < h1Words.length - 1 ? ' ' : '' }}
                </template>
              </h1>
              <p class="text-lg text-gray-700 leading-relaxed" :class="service.leadMore ? 'mb-4' : 'mb-8'" style="--i: 1">{{ service.lead }}</p>
              <p v-if="service.leadMore" class="text-lg text-gray-700 mb-8 leading-relaxed" style="--i: 2">{{ service.leadMore }}</p>
              <div v-if="service.inquiry" class="svc-cta-row flex flex-wrap gap-3" style="--i: 3">
                <button type="button" class="gx-btn" data-testid="offer-cta" @click="goToInquiry()">
                  {{ service.offerCta || service.inquiry.title }}
                </button>
                <button v-if="service.packages?.length" type="button" class="gx-ghost" @click="scrollToId('pakiety')">
                  {{ service.packagesTitle }}
                </button>
              </div>
            </div>
            <SocialFeedVisual v-if="service.heroVisual === 'social'" />
            <component :is="heroVisuals[service.heroVisual]" v-else-if="heroVisuals[service.heroVisual]" />
          </header>

          <template v-for="section in service.sections" :key="section.title">
            <section v-if="section.layout === 'cards'" class="mb-16">
              <div v-reveal class="max-w-3xl mb-8">
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ section.title }}</h2>
                <p v-if="section.text" class="text-gray-700 leading-relaxed">{{ section.text }}</p>
              </div>
              <ul
                class="grid grid-cols-1 sm:grid-cols-2 gap-4"
                :class="section.items.length % 4 === 0 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'"
                role="list"
              >
                <li
                  v-for="(item, index) in section.items"
                  :key="item"
                  v-reveal="(index % 4) * 90 + Math.floor(index / 4) * 60"
                  class="svc-scope"
                  @pointermove="trackPointer"
                >
                  <span class="svc-scope-num" aria-hidden="true">{{ String(index + 1).padStart(2, '0') }}</span>
                  <span>{{ item }}</span>
                </li>
              </ul>
            </section>

            <section v-else-if="section.layout === 'callout'" v-reveal class="svc-callout max-w-4xl mb-16">
              <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ section.title }}</h2>
              <p class="text-gray-700 leading-relaxed">{{ section.text }}</p>
            </section>

            <section v-else v-reveal class="max-w-3xl mb-12">
              <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ section.title }}</h2>
              <p v-if="section.text" class="text-gray-700 leading-relaxed">{{ section.text }}</p>
              <ul v-if="section.items?.length" class="mt-4 space-y-2">
                <li v-for="item in section.items" :key="item" class="text-gray-700">{{ item }}</li>
              </ul>
            </section>
          </template>

          <section v-if="service.packages?.length" id="pakiety" class="mb-20 scroll-mt-24" aria-labelledby="pakiety-title">
            <div v-reveal class="max-w-3xl mb-10">
              <h2 id="pakiety-title" class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ service.packagesTitle }}</h2>
              <p v-if="service.packagesIntro" class="text-gray-700 leading-relaxed">{{ service.packagesIntro }}</p>
            </div>
            <ul class="grid grid-cols-1 md:grid-cols-3 gap-6 md:items-stretch" role="list">
              <li
                v-for="(item, index) in service.packages"
                :key="item.id"
                v-reveal="index * 130"
                class="svc-pkg"
                :class="{ 'is-featured': item.featured }"
                :data-testid="`package-${item.id}`"
              >
                <span v-if="item.featured" class="svc-pkg-badge">{{ $t('packages.popular') }}</span>
                <h3 class="gx-h text-xl font-bold mb-1">{{ item.name }}</h3>
                <p class="gx-muted text-sm mb-5">{{ item.channels }}</p>
                <p class="mb-6">
                  <span class="gx-h text-4xl font-extrabold" :class="{ 'gx-gt': item.featured }">{{ item.price }}</span>
                  <span class="gx-muted ml-1.5 text-sm">{{ item.period }}</span>
                </p>
                <dl class="svc-pkg-stats mb-6">
                  <div v-for="stat in item.stats" :key="stat.label">
                    <dt>{{ stat.label }}</dt>
                    <dd><CountUp :value="stat.value" /></dd>
                  </div>
                </dl>
                <ul class="flex flex-col gap-2.5 mb-8 text-[15px] text-[#c9cde0]">
                  <li v-for="(feature, k) in item.includes" :key="feature" class="flex items-start gap-2.5">
                    <span class="gx-tick mt-0.5" :style="{ '--k': k }" aria-hidden="true">
                      <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 13l4 4L19 7" /></svg>
                    </span>
                    {{ feature }}
                  </li>
                </ul>
                <button
                  v-if="service.inquiry"
                  type="button"
                  class="mt-auto w-full"
                  :class="item.featured ? 'gx-btn' : 'gx-ghost'"
                  @click="goToInquiry(item.name)"
                >
                  {{ $t('serviceInquiry.choose') }}<span class="sr-only">: {{ item.name }}</span>
                </button>
              </li>
            </ul>
            <div v-reveal class="mt-8 max-w-4xl">
              <p v-if="service.packagesNote" class="text-sm text-gray-600 leading-relaxed">{{ service.packagesNote }}</p>
              <p v-if="service.adsNote" class="mt-3 text-sm text-gray-600 leading-relaxed">{{ service.adsNote }}</p>
            </div>
          </section>

          <section v-if="service.faq?.length" class="mb-20 grid grid-cols-1 lg:grid-cols-[minmax(0,0.8fr)_minmax(0,1.2fr)] gap-6 lg:gap-14">
            <h2 v-reveal class="text-2xl sm:text-3xl font-bold text-gray-900">{{ $t('articles.faqTitle') }}</h2>
            <div class="border-t border-gray-200">
              <div
                v-for="(item, index) in service.faq"
                :key="item.q"
                v-reveal="index * 70"
                class="svc-faq-item"
                :class="{ 'is-open': openFaq === index }"
              >
                <h3>
                  <button
                    :id="`faq-q-${index}`"
                    type="button"
                    class="svc-faq-q"
                    :aria-expanded="openFaq === index"
                    :aria-controls="`faq-a-${index}`"
                    @click="openFaq = openFaq === index ? null : index"
                  >
                    {{ item.q }}
                    <span class="svc-faq-icon" aria-hidden="true"></span>
                  </button>
                </h3>
                <div :id="`faq-a-${index}`" class="svc-faq-a" role="region" :aria-labelledby="`faq-q-${index}`">
                  <div><p>{{ item.a }}</p></div>
                </div>
              </div>
            </div>
          </section>

          <router-link v-if="!service.inquiry" to="/kontakt" class="btn-primary inline-flex">{{ $t('hero.cta') }}</router-link>

          <section
            v-if="service.inquiry"
            id="zapytanie"
            ref="inquirySection"
            class="grid grid-cols-1 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] gap-10 lg:gap-14 scroll-mt-24"
            aria-labelledby="zapytanie-title"
          >
            <div>
              <div v-reveal>
                <h2 id="zapytanie-title" class="text-2xl sm:text-3xl font-bold text-gray-900 mb-3">{{ service.inquiry.title }}</h2>
                <p class="text-gray-700 mb-10 leading-relaxed">{{ service.inquiry.subtitle }}</p>
              </div>
              <h3 v-reveal class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-5">{{ $t('serviceInquiry.stepsTitle') }}</h3>
              <ol v-reveal class="svc-steps">
                <li v-for="(step, index) in $tm('serviceInquiry.steps')" :key="index" v-reveal="250 + index * 220" class="svc-step">
                  <span class="svc-step-dot" aria-hidden="true">{{ index + 1 }}</span>
                  <div>
                    <p class="font-semibold text-gray-900">{{ step.title }}</p>
                    <p class="text-sm text-gray-600 leading-relaxed mt-1">{{ step.text }}</p>
                  </div>
                </li>
              </ol>
            </div>
            <div v-reveal="150">
              <ServiceInquiryForm
                ref="inquiryForm"
                :key="service.slug"
                :source="service.inquiry.source"
                :packages="service.packages || []"
                :channels="service.inquiry.channels || []"
              />
            </div>
          </section>
        </article>
      </div>

      <RelatedProjectList
        v-if="relatedProjects.length"
        :projects="relatedProjects"
        :title="$t('articles.relatedProjects')"
        :all-label="$t('articles.viewAllProjects')"
      />

      <PageCta
        :title="$t('services.cta.title')"
        :subtitle="$t('services.cta.subtitle')"
        :button-label="$t('services.cta.button')"
        :phone="$t('home.cta.phone')"
      />
    </template>
    <div v-else class="max-w-3xl mx-auto px-4 py-24 text-center">
      <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ $t('notFound.title') }}</h1>
      <router-link to="/uslugi" class="text-brand-600 font-semibold">{{ $t('nav.services') }}</router-link>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch, nextTick } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { findService } from '@/data/services'
import { getProjectsByKeys } from '@/data/projects'
import RelatedProjectList from '@/components/articles/RelatedProjectList.vue'
import PageCta from '@/components/common/PageCta.vue'
import ServiceInquiryForm from '@/components/services/ServiceInquiryForm.vue'
import SocialFeedVisual from '@/components/services/SocialFeedVisual.vue'
import CountUp from '@/components/services/CountUp.vue'
import WebAppVisual from '@/components/services/visuals/WebAppVisual.vue'
import CustomSoftwareVisual from '@/components/services/visuals/CustomSoftwareVisual.vue'
import AndroidVisual from '@/components/services/visuals/AndroidVisual.vue'
import StackVisual from '@/components/services/visuals/StackVisual.vue'
import ApiVisual from '@/components/services/visuals/ApiVisual.vue'
import B2bVisual from '@/components/services/visuals/B2bVisual.vue'
import WebsiteVisual from '@/components/services/visuals/WebsiteVisual.vue'
import { vReveal } from '@/directives/reveal'

const route = useRoute()
const { t, locale } = useI18n()

const service = computed(() => findService(route.params.slug, locale.value))
// service-pages.json `heroVisual` -> themed hero illustration ('social' is SocialFeedVisual)
const heroVisuals = {
  web: WebAppVisual,
  custom: CustomSoftwareVisual,
  android: AndroidVisual,
  stack: StackVisual,
  api: ApiVisual,
  b2b: B2bVisual,
  site: WebsiteVisual
}
const h1Words = computed(() => (service.value?.h1 || '').split(' '))

// FAQ accordion: first answer open, reset when switching service pages
const openFaq = ref(0)
watch(() => route.params.slug, () => { openFaq.value = 0 })

const categoryLabelKeys = {
  mobile: 'portfolio.filters.mobile',
  website: 'portfolio.filters.websites',
  webapp: 'portfolio.filters.webapps',
  ecommerce: 'portfolio.filters.ecommerce',
  crm: 'portfolio.filters.crm'
}

const relatedProjects = computed(() => {
  if (!service.value?.relatedInspirations?.length) {
    return []
  }
  return getProjectsByKeys(service.value.relatedInspirations).map((project) => ({
    ...project,
    title: t(`portfolio.projects.${project.key}.title`),
    description: t(`portfolio.projects.${project.key}.description`),
    categoryLabel: t(categoryLabelKeys[project.category] || 'portfolio.filters.all')
  }))
})

const inquirySection = ref(null)
const inquiryForm = ref(null)

const reduceMotion = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches

const scrollToId = (id) => {
  document.getElementById(id)?.scrollIntoView({ behavior: reduceMotion() ? 'auto' : 'smooth', block: 'start' })
}

// "Poproś o ofertę" / package buttons: preselect the package, scroll to the form, focus the first field
const goToInquiry = async (packageName) => {
  if (packageName) {
    inquiryForm.value?.choosePackage(packageName)
  }
  await nextTick()
  inquirySection.value?.scrollIntoView({ behavior: reduceMotion() ? 'auto' : 'smooth', block: 'start' })
  inquirySection.value?.querySelector('input')?.focus({ preventScroll: true })
}

// Spotlight that follows the pointer on scope cards
const trackPointer = (event) => {
  const rect = event.currentTarget.getBoundingClientRect()
  event.currentTarget.style.setProperty('--mx', `${event.clientX - rect.left}px`)
  event.currentTarget.style.setProperty('--my', `${event.clientY - rect.top}px`)
}
</script>
