<template>
  <div class="pt-12 sm:pt-14 lg:pt-16">
    <template v-if="app">
      <header class="bg-white border-b border-gray-200 py-12 sm:py-16 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <nav class="mb-6 text-sm text-gray-500" aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-2">
              <li><router-link to="/aplikacje" class="hover:text-brand-600">Nasze oprogramowanie</router-link></li>
              <li aria-hidden="true">/</li>
              <li class="text-gray-900 font-medium">{{ app.name }}</li>
            </ol>
          </nav>

          <div class="grid lg:grid-cols-[1fr_auto] gap-12 items-center">
          <div class="flex flex-col sm:flex-row sm:items-start gap-5">
            <AppImage
              :src="app.icon"
              :alt="`Ikona ${app.name}`"
              :missing-label="app.iconMissing"
              frame-class="aspect-square w-20 h-20 shrink-0"
              img-class="w-20 h-20 object-contain"
            />
            <div>
              <h1 class="text-4xl md:text-5xl font-bold text-gray-900 mb-3">{{ app.name }}</h1>
              <p class="text-lg sm:text-xl text-gray-600 max-w-7xl">{{ app.tagline }}</p>
              <dl class="mt-6 space-y-2 text-gray-700">
                <div>
                  <dt class="inline font-semibold text-gray-900">Producent / wydawca: </dt>
                  <dd class="inline">{{ app.publisherName }}</dd>
                </div>
                <div>
                  <dt class="inline font-semibold text-gray-900">Platforma: </dt>
                  <dd class="inline">{{ app.platform }}</dd>
                </div>
              </dl>
              <p class="mt-2 text-sm text-gray-600">{{ app.platformNote }}</p>
              <div v-if="app.appUrl || app.playUrl" class="mt-6 flex flex-wrap items-center gap-4">
                <GooglePlayBadge v-if="app.playUrl" :href="app.playUrl" :app-name="app.name" />
                <a v-if="app.appUrl" :href="app.appUrl" class="btn-primary">{{ app.appUrlLabel || `Otwórz ${app.name}` }}</a>
              </div>
            </div>
          </div>

          <div v-if="portrait.length" :key="`fan-${app.slug}`" class="hero-fan" aria-hidden="true">
            <span class="gx-spin-ring hero-ring"></span>
            <PhoneMock
              class="fan-l"
              :screens="rotate(portrait, 1)"
              :interval="5200"
              :delay="0.8"
            />
            <PhoneMock
              class="fan-r"
              :screens="rotate(portrait, 2)"
              :interval="5900"
              :delay="1.6"
            />
            <PhoneMock
              class="fan-c"
              :screens="portrait"
              :interval="3600"
              :toasts="app.features.map((f) => f.title)"
              :icon="app.icon"
              :app-name="app.name"
              priority
            />
          </div>
          </div>
        </div>
      </header>

      <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">O aplikacji</h2>
          <p v-for="(paragraph, index) in app.about" :key="index" class="text-gray-700 leading-relaxed mb-4 text-base sm:text-lg">
            {{ paragraph }}
          </p>
        </div>
      </section>

      <section class="py-16 sm:py-20 bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">Najważniejsze funkcje</h2>
          <ul class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <li v-for="feature in app.features" :key="feature.title" class="bg-white border border-gray-200 rounded-lg p-6">
              <h3 class="text-xl font-bold text-gray-900 mb-2">{{ feature.title }}</h3>
              <p class="text-gray-700 leading-relaxed">{{ feature.text }}</p>
            </li>
          </ul>
        </div>
      </section>

      <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-8">Jak działa aplikacja?</h2>
          <ol class="space-y-6">
            <li v-for="(step, index) in app.steps" :key="index" class="flex gap-4">
              <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-brand-600 text-sm font-semibold text-white">
                {{ index + 1 }}
              </span>
              <p class="text-gray-700 leading-relaxed pt-1">{{ step }}</p>
            </li>
          </ol>
          <p class="mt-8 text-gray-800 leading-relaxed font-medium">{{ app.result }}</p>
        </div>
      </section>

      <section v-if="app.screenshots && app.screenshots.length" class="py-16 sm:py-24 bg-gray-50 border-y border-gray-100 overflow-x-clip">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-10">Zobacz aplikację</h2>

          <div v-if="portrait.length" :key="`show-${app.slug}`" class="grid lg:grid-cols-[auto_1fr] gap-10 lg:gap-16 items-center" data-testid="app-showcase-player">
            <div class="showcase-phone">
              <PhoneMock
                v-model="shotIndex"
                :screens="portrait"
                :interval="4200"
                :toasts="app.features.map((f) => f.title)"
                :icon="app.icon"
                :app-name="app.name"
                dots
              />
            </div>
            <ol class="space-y-3">
              <li v-for="(shot, i) in portrait" :key="shot.src">
                <button
                  type="button"
                  class="shot-step"
                  :class="{ on: i === shotIndex }"
                  :aria-pressed="i === shotIndex"
                  @click="shotIndex = i"
                >
                  <span class="shot-num">{{ String(i + 1).padStart(2, '0') }}</span>
                  <span class="text-left leading-relaxed">{{ shot.caption }}</span>
                </button>
              </li>
            </ol>
          </div>

          <div v-if="landscape.length" class="mt-16 grid gap-10" :class="landscape.length > 1 ? 'md:grid-cols-2' : 'max-w-2xl mx-auto'">
            <figure v-for="(shot, i) in landscape" :key="shot.src">
              <PhoneMock :screens="[shot]" landscape :delay="i * 1.2" />
              <figcaption class="mt-5 text-sm text-gray-600 leading-relaxed text-center">{{ shot.caption }}</figcaption>
            </figure>
          </div>
        </div>
      </section>

      <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">Informacje administracyjne</h2>
          <p class="text-gray-700 mb-4">Właścicielem i producentem aplikacji jest:</p>
          <address class="not-italic text-gray-800 leading-relaxed">
            <p class="font-semibold">{{ app.publisherName }}</p>
            <p>NIP: {{ app.nip }}</p>
            <p>
              E-mail:
              <a :href="`mailto:${app.email}`" class="text-brand-600 hover:text-brand-700">{{ app.email }}</a>
            </p>
            <p>
              Strona:
              <a :href="app.website" class="text-brand-600 hover:text-brand-700">{{ app.website }}</a>
            </p>
          </address>
        </div>
      </section>

      <section class="py-16 bg-gray-50 border-y border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-6">Dokumenty i informacje</h2>
          <ul class="space-y-3 text-gray-800">
            <li>
              <a v-if="app.privacyUrl" :href="app.privacyUrl" class="text-brand-600 hover:text-brand-700 font-medium">Polityka prywatności</a>
              <router-link v-else :to="`/aplikacje/${app.slug}/polityka-prywatnosci`" class="text-brand-600 hover:text-brand-700 font-medium">
                Polityka prywatności
              </router-link>
            </li>
            <li>
              <a v-if="app.termsUrl" :href="app.termsUrl" class="text-brand-600 hover:text-brand-700 font-medium">Regulamin</a>
              <router-link v-else :to="`/aplikacje/${app.slug}/regulamin`" class="text-brand-600 hover:text-brand-700 font-medium">
                Regulamin
              </router-link>
            </li>
            <li>
              <a :href="`mailto:${app.email}`" class="text-brand-600 hover:text-brand-700 font-medium">Kontakt z producentem</a>
            </li>
            <li>
              <a :href="app.website" class="text-brand-600 hover:text-brand-700 font-medium">Strona główna GESOFT</a>
            </li>
          </ul>
        </div>
      </section>

      <section class="py-16 sm:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
          <h2 class="text-2xl sm:text-3xl font-bold text-gray-900 mb-4">Kontakt</h2>
          <p class="text-gray-700 mb-4">W sprawie aplikacji napisz do producenta:</p>
          <address class="not-italic text-gray-800 leading-relaxed">
            <p class="font-semibold">{{ app.publisherName }}</p>
            <p>
              E-mail:
              <a :href="`mailto:${app.email}`" class="text-brand-600 hover:text-brand-700">{{ app.email }}</a>
            </p>
          </address>
        </div>
      </section>
    </template>

    <div v-else class="max-w-7xl mx-auto px-4 py-24 text-center">
      <h1 class="text-3xl font-bold text-gray-900 mb-4">Nie znaleziono strony</h1>
      <router-link to="/aplikacje" class="text-brand-600 font-semibold">Nasze oprogramowanie</router-link>
    </div>
  </div>
</template>

<script setup>
import { computed, ref, watch } from 'vue'
import { useRoute } from 'vue-router'
import AppImage from '@/components/apps/AppImage.vue'
import PhoneMock from '@/components/apps/PhoneMock.vue'
import GooglePlayBadge from '@/components/apps/GooglePlayBadge.vue'
import { findApp } from '@/data/apps'

const route = useRoute()
const app = computed(() => findApp(route.params.slug))
const portrait = computed(() => (app.value?.screenshots || []).filter((s) => !s.landscape))
const landscape = computed(() => (app.value?.screenshots || []).filter((s) => s.landscape))
const shotIndex = ref(0)
watch(() => route.params.slug, () => { shotIndex.value = 0 })

const rotate = (list, n) => list.slice(n % list.length).concat(list.slice(0, n % list.length))
</script>

<style scoped>
.hero-fan {
  position: relative;
  width: 100%;
  max-width: 420px;
  height: 440px;
  margin: 0 auto;
}
@media (min-width: 640px) { .hero-fan { height: 520px; } }
@media (min-width: 1024px) { .hero-fan { width: 440px; } }
.hero-ring { width: 380px; height: 380px; left: 50%; top: 50%; margin: -190px 0 0 -190px; }
.fan-c, .fan-l, .fan-r { position: absolute; top: 0; }
.fan-c { z-index: 2; width: 200px; left: 50%; margin-left: -100px; }
.fan-l, .fan-r { width: 160px; top: 10%; opacity: 0.7; filter: saturate(0.85); }
.fan-l { left: 0; transform: rotate(-12deg); }
.fan-r { right: 0; transform: rotate(12deg); }
@media (min-width: 640px) {
  .fan-c { width: 235px; margin-left: -117px; }
  .fan-l, .fan-r { width: 185px; }
}

.showcase-phone { width: min(280px, 72vw); margin: 0 auto; }

.shot-step {
  display: flex;
  width: 100%;
  align-items: flex-start;
  gap: 16px;
  padding: 18px 20px;
  border-radius: 16px;
  border: 1px solid rgba(255, 255, 255, 0.08);
  background: rgba(255, 255, 255, 0.025);
  color: #a9aec8;
  font-size: 1.05rem;
  transition: background 0.35s ease, border-color 0.35s ease, color 0.35s ease, transform 0.35s ease;
}
.shot-step:hover { color: #e6e8f5; border-color: rgba(255, 255, 255, 0.18); }
.shot-step.on {
  color: #fff;
  transform: translateX(6px);
  border-color: rgba(232, 25, 122, 0.5);
  background: linear-gradient(100deg, rgba(255, 61, 46, 0.14), rgba(232, 25, 122, 0.1) 45%, rgba(123, 92, 255, 0.08));
  box-shadow: 0 18px 40px -22px rgba(232, 25, 122, 0.7);
}
.shot-num {
  flex-shrink: 0;
  font-family: 'Outfit', sans-serif;
  font-weight: 700;
  font-size: 0.85rem;
  padding-top: 0.2rem;
  color: rgba(255, 255, 255, 0.35);
}
.shot-step.on .shot-num {
  background: linear-gradient(90deg, #ff3d2e, #e8197a);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}
@media (prefers-reduced-motion: reduce) { .shot-step { transition: none; } }
</style>
