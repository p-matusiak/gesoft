<template>
  <div class="pt-12 sm:pt-14 lg:pt-16">
    <template v-if="service">
      <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-2">
          <li>
            <router-link to="/uslugi" class="hover:text-brand-600">{{ $t('nav.services') }}</router-link>
          </li>
          <li aria-hidden="true">/</li>
          <li class="text-gray-900 font-medium">{{ service.navLabel }}</li>
        </ol>
      </nav>

      <article class="pb-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
          <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-4">{{ service.h1 }}</h1>
          <p class="text-lg text-gray-700 leading-relaxed" :class="service.leadMore ? 'mb-4' : 'mb-10'">{{ service.lead }}</p>
          <p v-if="service.leadMore" class="text-lg text-gray-700 mb-8 leading-relaxed">{{ service.leadMore }}</p>
          <button
            v-if="service.inquiry"
            type="button"
            class="gx-btn mb-12"
            data-testid="offer-cta"
            @click="goToInquiry()"
          >
            {{ service.offerCta || service.inquiry.title }}
          </button>

          <section v-for="section in service.sections" :key="section.title" class="mb-10">
            <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ section.title }}</h2>
            <p v-if="section.text" class="text-gray-700 leading-relaxed">{{ section.text }}</p>
            <ul v-if="section.items?.length" class="mt-4 space-y-2">
              <li v-for="item in section.items" :key="item" class="text-gray-700">{{ item }}</li>
            </ul>
          </section>

        </div>

        <section v-if="service.packages?.length" id="pakiety" class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mb-16" aria-labelledby="pakiety-title">
          <div class="max-w-3xl mb-8">
            <h2 id="pakiety-title" class="text-2xl font-bold text-gray-900 mb-3">{{ service.packagesTitle }}</h2>
            <p v-if="service.packagesIntro" class="text-gray-700 leading-relaxed">{{ service.packagesIntro }}</p>
          </div>
          <ul class="grid grid-cols-1 md:grid-cols-3 gap-6 md:items-stretch" role="list">
            <li
              v-for="item in service.packages"
              :key="item.id"
              class="svc-pkg"
              :class="{ 'is-featured': item.featured }"
              :data-testid="`package-${item.id}`"
            >
              <h3 class="gx-h text-xl font-bold mb-1">{{ item.name }}</h3>
              <p class="gx-muted text-sm mb-5">{{ item.channels }}</p>
              <p class="mb-6">
                <span class="gx-h text-4xl font-extrabold" :class="{ 'gx-gt': item.featured }">{{ item.price }}</span>
                <span class="gx-muted ml-1.5 text-sm">{{ item.period }}</span>
              </p>
              <dl class="svc-pkg-stats mb-6">
                <div v-for="stat in item.stats" :key="stat.label">
                  <dt>{{ stat.label }}</dt>
                  <dd>{{ stat.value }}</dd>
                </div>
              </dl>
              <ul class="flex flex-col gap-2.5 mb-8 text-[15px] text-[#c9cde0]">
                <li v-for="feature in item.includes" :key="feature" class="flex items-start gap-2.5">
                  <span class="gx-tick mt-0.5" aria-hidden="true">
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
          <p v-if="service.packagesNote" class="mt-8 text-sm text-gray-600 leading-relaxed max-w-4xl">{{ service.packagesNote }}</p>
          <p v-if="service.adsNote" class="mt-3 text-sm text-gray-600 leading-relaxed max-w-4xl">{{ service.adsNote }}</p>
        </section>

        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
          <section v-if="service.faq?.length" class="mb-12">
            <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ $t('articles.faqTitle') }}</h2>
            <dl class="space-y-6">
              <div v-for="item in service.faq" :key="item.q">
                <dt class="font-semibold text-gray-900">{{ item.q }}</dt>
                <dd class="text-gray-700 mt-1 leading-relaxed">{{ item.a }}</dd>
              </div>
            </dl>
          </section>

          <router-link v-if="!service.inquiry" to="/kontakt" class="btn-primary inline-flex">{{ $t('hero.cta') }}</router-link>
        </div>

        <section
          v-if="service.inquiry"
          id="zapytanie"
          ref="inquirySection"
          class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 scroll-mt-24"
          aria-labelledby="zapytanie-title"
        >
          <h2 id="zapytanie-title" class="text-2xl font-bold text-gray-900 mb-2">{{ service.inquiry.title }}</h2>
          <p class="text-gray-700 mb-6 leading-relaxed">{{ service.inquiry.subtitle }}</p>
          <ServiceInquiryForm
            ref="inquiryForm"
            :key="service.slug"
            :source="service.inquiry.source"
            :packages="service.packages || []"
            :channels="service.inquiry.channels || []"
          />
        </section>
      </article>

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
import { computed, ref, nextTick } from 'vue'
import { useRoute } from 'vue-router'
import { useI18n } from 'vue-i18n'
import { findService } from '@/data/services'
import { getProjectsByKeys } from '@/data/projects'
import RelatedProjectList from '@/components/articles/RelatedProjectList.vue'
import PageCta from '@/components/common/PageCta.vue'
import ServiceInquiryForm from '@/components/services/ServiceInquiryForm.vue'

const route = useRoute()
const { t, locale } = useI18n()

const service = computed(() => findService(route.params.slug, locale.value))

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

// "Poproś o ofertę" / package buttons: preselect the package, scroll to the form, focus the first field
const goToInquiry = async (packageName) => {
  if (packageName) {
    inquiryForm.value?.choosePackage(packageName)
  }
  await nextTick()
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  inquirySection.value?.scrollIntoView({ behavior: reduce ? 'auto' : 'smooth', block: 'start' })
  inquirySection.value?.querySelector('input')?.focus({ preventScroll: true })
}
</script>

<style scoped>
.svc-pkg {
  position: relative;
  display: flex;
  flex-direction: column;
  padding: 2rem;
  border-radius: 24px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: linear-gradient(170deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.015));
  transition: transform 0.35s ease, border-color 0.35s ease, box-shadow 0.35s ease;
}
.svc-pkg:hover {
  transform: translateY(-6px);
  border-color: rgba(255, 255, 255, 0.22);
  box-shadow: 0 30px 80px -34px var(--gx-b);
}
.svc-pkg.is-featured {
  border: 1px solid transparent;
  background:
    linear-gradient(170deg, #161227, #0b0b16) padding-box,
    linear-gradient(135deg, var(--gx-a), var(--gx-b), var(--gx-c)) border-box;
  box-shadow: 0 30px 90px -40px var(--gx-b);
}
.svc-pkg-stats {
  display: grid;
  grid-template-columns: repeat(3, minmax(0, 1fr));
  gap: 0.5rem;
  padding: 0.9rem 0.5rem;
  border-radius: 16px;
  background: rgba(255, 255, 255, 0.04);
  text-align: center;
}
.svc-pkg-stats dt {
  order: 2;
  font-size: 0.72rem;
  line-height: 1.25;
  color: #a9aec8;
}
.svc-pkg-stats dd {
  font-size: 1.5rem;
  font-weight: 800;
  color: #fff;
}
.svc-pkg-stats div {
  display: flex;
  flex-direction: column-reverse;
  gap: 0.15rem;
}
@media (prefers-reduced-motion: reduce) {
  .svc-pkg,
  .svc-pkg:hover { transition: none; transform: none; }
}
</style>
