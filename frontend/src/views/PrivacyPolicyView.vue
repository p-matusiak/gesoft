<template>
  <div class="pt-12 sm:pt-14 lg:pt-16 pb-20">
    <article class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">{{ policy.title }}</h1>
      <p class="text-gray-600 mb-10">{{ policy.updated }}</p>

      <section v-for="section in policy.sections" :key="section.heading" class="mb-10">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ section.heading }}</h2>
        <p v-for="(paragraph, index) in section.paragraphs" :key="index" class="text-gray-700 leading-relaxed mb-4">
          {{ paragraph }}
        </p>
      </section>

      <button type="button" class="gx-ghost" @click="openConsentSettings">{{ $t('footer.cookieSettings') }}</button>
    </article>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import privacyPolicy from '@/data/privacy-policy.json'
import { openConsentSettings } from '@/services/consent'

const { locale } = useI18n()
const policy = computed(() => privacyPolicy[locale.value] || privacyPolicy.pl)
</script>
