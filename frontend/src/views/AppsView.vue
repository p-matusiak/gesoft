<template>
  <div class="pt-12 sm:pt-14 lg:pt-16">
    <PageHeader
      wall="apps"
      title="Nasze oprogramowanie"
      subtitle="Aplikacje GESOFT na Androida. Poznaj ich możliwości i pobierz je z Google Play."
    />

    <section class="py-16 sm:py-24">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <ul class="space-y-10 sm:space-y-16">
          <li v-for="(app, i) in apps" :key="app.slug" data-testid="app-showcase">
            <article class="app-panel gx-rv-page">
              <div class="app-panel-bg" aria-hidden="true"></div>

              <div class="relative z-[1] flex flex-col" :class="{ 'lg:order-2': i % 2 }">
                <div class="flex items-center gap-4 mb-6">
                  <span class="app-icon-ring">
                    <AppImage
                      :src="app.icon"
                      :alt="`Ikona ${app.name}`"
                      :missing-label="app.iconMissing"
                      frame-class="aspect-square w-16 h-16 shrink-0"
                      img-class="w-16 h-16 rounded-2xl object-contain"
                    />
                  </span>
                  <div>
                    <h2 class="gx-h text-3xl sm:text-4xl font-bold text-white">{{ app.name }}</h2>
                    <p class="mt-1 inline-flex items-center gap-2 text-sm gx-muted">
                      <span class="gx-dot" aria-hidden="true"></span>{{ app.platform }} · {{ app.playUrl ? 'Google Play' : 'wkrótce w Google Play' }}
                    </p>
                  </div>
                </div>
                <p class="gx-gt-soft text-lg sm:text-xl font-semibold mb-4">{{ app.tagline }}</p>
                <p class="gx-muted leading-relaxed mb-6">{{ app.summary }}</p>
                <ul class="flex flex-wrap gap-2 mb-8" aria-label="Najważniejsze funkcje">
                  <li v-for="f in app.features" :key="f.title" class="app-pill">
                    <svg viewBox="0 0 20 20" class="w-3.5 h-3.5" aria-hidden="true"><path fill="currentColor" d="M8 13.6 4.4 10l-1.4 1.4L8 16.4l9-9L15.6 6z" /></svg>
                    {{ f.title }}
                  </li>
                </ul>
                <div class="flex flex-wrap gap-3 items-center mt-auto">
                  <router-link :to="`/aplikacje/${app.slug}`" class="gx-btn">
                    Zobacz aplikację <span class="gx-arrow" aria-hidden="true">→</span>
                  </router-link>
                  <GooglePlayBadge v-if="app.playUrl" :href="app.playUrl" :app-name="app.name" />
                </div>
              </div>

              <div class="app-stage" :class="{ 'lg:order-1': i % 2 }" aria-hidden="true">
                <span class="gx-spin-ring app-ring-1"></span>
                <span class="gx-spin-ring app-ring-2"></span>
                <PhoneMock
                  class="app-phone-back"
                  :screens="portrait(app).slice(1).concat(portrait(app).slice(0, 1))"
                  :interval="4700"
                  :delay="1.4"
                  :start="1"
                />
                <PhoneMock
                  class="app-phone-front"
                  :screens="portrait(app)"
                  :interval="3600 + i * 300"
                  :delay="i * 0.6"
                  :toasts="app.features.map((f) => f.title)"
                  :icon="app.icon"
                  :app-name="app.name"
                  :priority="i === 0"
                />
                <span class="gx-chip gx-glass gx-fl1 app-chip-1">
                  <span class="gx-dot"></span>{{ app.features[0]?.title }}
                </span>
                <span class="gx-chip gx-glass gx-fl2 app-chip-2">⚡ {{ app.features[1]?.title }}</span>
              </div>
            </article>
          </li>
        </ul>
      </div>
    </section>
  </div>
</template>

<script setup>
import PageHeader from '@/components/common/PageHeader.vue'
import AppImage from '@/components/apps/AppImage.vue'
import PhoneMock from '@/components/apps/PhoneMock.vue'
import GooglePlayBadge from '@/components/apps/GooglePlayBadge.vue'
import { appList } from '@/data/apps'

const apps = appList()

const portrait = (app) => (app.screenshots || []).filter((s) => !s.landscape)
</script>

<style scoped>
.app-panel {
  position: relative;
  display: grid;
  gap: 2.5rem;
  align-items: center;
  padding: 1.75rem;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.1);
  background: linear-gradient(160deg, rgba(255, 255, 255, 0.05), rgba(255, 255, 255, 0.015));
  overflow: clip;
}
@media (min-width: 640px) { .app-panel { padding: 2.75rem; } }
@media (min-width: 1024px) { .app-panel { grid-template-columns: 1.05fr 1fr; padding: 3.5rem; gap: 3rem; } }

.app-panel-bg {
  position: absolute;
  inset: -15%;
  pointer-events: none;
  background:
    radial-gradient(40% 60% at 85% 50%, rgba(232, 25, 122, 0.2), transparent 70%),
    radial-gradient(35% 50% at 70% 90%, rgba(123, 92, 255, 0.22), transparent 70%),
    radial-gradient(30% 40% at 95% 10%, rgba(255, 61, 46, 0.16), transparent 70%);
  animation: app-bg 14s ease-in-out infinite alternate;
}
li:nth-child(even) .app-panel-bg { scale: -1 1; }
@keyframes app-bg {
  from { translate: 0 0; }
  to { translate: -6% 4%; }
}

.app-icon-ring {
  position: relative;
  padding: 3px;
  border-radius: 20px;
  background: conic-gradient(from var(--gx-ang, 0deg), #ff3d2e, #e8197a, #7b5cff, #ff3d2e);
  animation: gx-ang 6s linear infinite;
  box-shadow: 0 10px 30px -8px rgba(232, 25, 122, 0.6);
}
.app-icon-ring :deep(img) { display: block; background: #07080f; }

.gx-gt-soft {
  background: linear-gradient(90deg, #ff8a7f, #f06bb0, #a995ff);
  -webkit-background-clip: text;
  background-clip: text;
  color: transparent;
}

.app-pill {
  display: inline-flex;
  align-items: center;
  gap: 6px;
  padding: 7px 12px;
  border-radius: 999px;
  font-size: 13px;
  font-weight: 600;
  color: #e6e8f5;
  background: rgba(255, 255, 255, 0.05);
  border: 1px solid rgba(255, 255, 255, 0.1);
}
.app-pill svg { color: #ff6b5e; }

.app-stage {
  position: relative;
  height: 470px;
  max-width: 460px;
  width: 100%;
  margin: 0 auto;
}
@media (min-width: 640px) { .app-stage { height: 560px; } }

.app-ring-1 { width: 420px; height: 420px; left: 50%; top: 50%; margin: -210px 0 0 -210px; }
.app-ring-2 { width: 300px; height: 300px; left: 50%; top: 50%; margin: -150px 0 0 -150px; animation-direction: reverse; border-color: rgba(232, 25, 122, 0.22); }

.app-phone-back {
  position: absolute;
  width: 168px;
  left: 4%;
  top: 9%;
  transform: rotate(-9deg);
  opacity: 0.75;
  filter: saturate(0.85);
}
.app-phone-front {
  position: absolute;
  z-index: 2;
  width: 200px;
  left: 50%;
  top: 2%;
  margin-left: -60px;
  transform: rotate(4deg);
}
@media (min-width: 640px) {
  .app-phone-back { width: 205px; }
  .app-phone-front { width: 245px; margin-left: -70px; }
}

.app-chip-1 { z-index: 3; left: 0; bottom: 14%; }
.app-chip-2 { z-index: 3; right: 0; top: 16%; }
@media (max-width: 420px) {
  .app-chip-1, .app-chip-2 { font-size: 11px; padding: 8px 10px; }
  .app-chip-2 { top: auto; bottom: 3%; right: 0; }
}
</style>
