<template>
  <VisualStage :logos="['vite', 'tailwindcss', 'nginx', 'php']" :toasts="tm('heroVisuals.site.toasts')" :card-title="t('heroVisuals.site.card')">
    <div class="shv-site-wrap">
      <div class="shv-win shv-win--wide shv-site">
        <div class="shv-bar"><i></i><i></i><i></i><span>twojafirma.pl</span></div>
        <div class="shv-page">
          <div class="shv-pnav"><span class="shv-logo"></span><span class="sfv-line w-10"></span><span class="sfv-line w-10"></span><span class="shv-pbtn"></span></div>
          <div class="shv-phero"><div class="flex flex-col gap-2"><span class="shv-h"></span><span class="sfv-line w-16"></span><span class="shv-pbtn shv-pbtn--lg"></span></div><span class="shv-pimg"></span></div>
          <div class="shv-pcards"><span v-for="n in 3" :key="n" :style="{ '--n': n }"></span></div>
        </div>
        <span class="shv-cursor"><svg viewBox="0 0 24 24"><path d="M5 3l14 8-6 1.5L10 19z" /></svg></span>
      </div>
      <div class="sfv-phone shv-mini-phone">
        <div class="sfv-screen shv-mini-screen">
          <span class="shv-logo"></span><span class="shv-h"></span><span class="sfv-line"></span><span class="shv-pimg"></span><span class="shv-pbtn"></span>
        </div>
      </div>
    </div>
    <template #card>
      <ul class="shv-checklist">
        <li v-for="(item, i) in tm('heroVisuals.site.checks')" :key="item" :style="{ '--n': i }"><span></span>{{ item }}</li>
      </ul>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()
</script>
