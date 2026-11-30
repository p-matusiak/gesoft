<template>
  <div>
    <PageHero
      wall="technologies"
      :title="$t('technologies.header.title')"
      :subtitle="$t('technologies.header.subtitle')"
    />

    <section class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl mb-12">
          <h2 class="section-title">{{ $t('technologies.mainStack.title') }}</h2>
          <p class="text-gray-600 text-base sm:text-lg">{{ $t('technologies.mainStack.subtitle') }}</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
          <div v-for="group in groups" :key="group.title">
            <h3 class="heading-3 text-gray-900 mb-4">{{ group.title }}</h3>
            <ul class="space-y-4">
              <li v-for="item in group.items" :key="item.name">
                <p class="font-semibold text-gray-900">{{ item.name }}</p>
                <p class="text-gray-600 text-sm leading-relaxed mt-1">{{ item.description }}</p>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

    <section class="py-16 sm:py-20 bg-gray-50 border-y border-gray-100">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-2xl">
          <h2 class="section-title">{{ $t('technologies.why.title') }}</h2>
          <p class="text-gray-700 mb-4 leading-relaxed">{{ $t('technologies.why.subtitle') }}</p>
          <p class="text-gray-700 leading-relaxed">{{ $t('technologies.why.note') }}</p>
        </div>
      </div>
    </section>

    <section class="py-16 sm:py-20 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <p class="text-sm font-semibold text-brand-600 mb-3">WIEDZA TECHNICZNA</p>
        <h2 class="section-title">Dlaczego wybieramy te technologie</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center mt-8">
          <router-link to="/technologie/laravel"><img src="/technologie/laravel/development.jpg" alt="Laptop z edytorem kodu — przewodnik po Laravelu" width="1600" height="1067" loading="lazy" class="w-full h-64 object-cover rounded-lg" /></router-link>
          <div><p class="text-gray-700 text-lg leading-relaxed mb-6">Laravel pomaga nam tworzyć aplikacje do obsługi zamówień, rezerwacji i klientów. Wyjaśniamy prostym językiem, jak działa taki program i co może ułatwić w pracy Twojej firmy.</p><router-link to="/technologie/laravel" class="btn-primary">Dlaczego wybieramy Laravel</router-link></div>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-center mt-14 border-t border-gray-100 pt-12">
          <router-link to="/technologie/vue-primevue"><img src="/technologie/laravel/collaboration.jpg" alt="Wspólna praca nad interfejsem aplikacji Vue.js i PrimeVue" width="1600" height="1067" loading="lazy" class="w-full h-64 object-cover rounded-lg" /></router-link>
          <div><h3 class="text-2xl font-bold mb-4">Vue.js i PrimeVue</h3><p class="text-gray-700 text-lg leading-relaxed mb-6">Vue.js i PrimeVue pomagają nam tworzyć wygodne formularze, listy i panele. Pokazujemy, co dają użytkownikom oraz dlaczego wybieramy je do określonych projektów.</p><router-link to="/technologie/vue-primevue" class="btn-primary">Dlaczego wybieramy Vue.js i PrimeVue</router-link></div>
        </div>
      </div>
    </section>

    <PageCta
      :title="$t('technologies.cta.title')"
      :subtitle="$t('technologies.cta.subtitle')"
      :button-label="$t('technologies.cta.button')"
      :phone="$t('home.cta.phone')"
    />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useI18n } from 'vue-i18n'
import PageHero from '@/components/common/PageHero.vue'
import PageCta from '@/components/common/PageCta.vue'

const { tm } = useI18n()
const groups = computed(() => tm('technologies.groups'))
</script>
