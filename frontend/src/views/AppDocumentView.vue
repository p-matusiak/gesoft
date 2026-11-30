<template>
  <div class="pt-12 sm:pt-14 lg:pt-16 pb-20">
    <article v-if="app && document" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
        <ol class="flex flex-wrap items-center gap-2">
          <li><router-link to="/aplikacje" class="hover:text-brand-600">Nasze oprogramowanie</router-link></li>
          <li aria-hidden="true">/</li>
          <li><router-link :to="`/aplikacje/${app.slug}`" class="hover:text-brand-600">{{ app.name }}</router-link></li>
          <li aria-hidden="true">/</li>
          <li class="text-gray-900 font-medium">{{ document.title }}</li>
        </ol>
      </nav>

      <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 mb-3">{{ document.title }}</h1>
      <p class="text-gray-600 mb-10">Data dokumentu: {{ document.date }}</p>

      <section v-for="section in document.sections" :key="section.heading" class="mb-10">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">{{ section.heading }}</h2>
        <p
          v-for="(paragraph, index) in section.paragraphs"
          :key="index"
          class="text-gray-700 leading-relaxed mb-4"
        >
          <RichText :text="paragraph" />
        </p>
      </section>

      <nav class="border-t border-gray-200 pt-8 text-sm" aria-label="Dokumenty aplikacji">
        <ul class="space-y-2">
          <li>
            <router-link :to="`/aplikacje/${app.slug}`" class="text-brand-600 hover:text-brand-700">
              {{ app.name }}
            </router-link>
          </li>
          <li>
            <router-link :to="`/aplikacje/${app.slug}/polityka-prywatnosci`" class="text-brand-600 hover:text-brand-700">
              Polityka prywatności
            </router-link>
          </li>
          <li>
            <router-link :to="`/aplikacje/${app.slug}/regulamin`" class="text-brand-600 hover:text-brand-700">
              Regulamin
            </router-link>
          </li>
        </ul>
      </nav>
    </article>

    <div v-else class="max-w-7xl mx-auto px-4 py-24 text-center">
      <h1 class="text-3xl font-bold text-gray-900 mb-4">Nie znaleziono strony</h1>
      <router-link to="/aplikacje" class="text-brand-600 font-semibold">Nasze oprogramowanie</router-link>
    </div>
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import RichText from '@/components/apps/RichText.vue'
import { findApp } from '@/data/apps'

const route = useRoute()

const app = computed(() => findApp(route.params.slug))
const document = computed(() => {
  if (!app.value) {
    return null
  }
  if (route.meta.document === 'privacy') {
    return app.value.privacy
  }
  if (route.meta.document === 'terms') {
    return app.value.terms
  }
  return null
})
</script>
