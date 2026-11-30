<template>
  <VisualStage :logos="['laravel', 'vuedotjs', 'postgresql', 'elasticsearch']" :toasts="tm('heroVisuals.b2b.toasts')" :card-title="t('heroVisuals.b2b.card')">
    <div class="shv-win shv-win--wide">
      <div class="shv-bar"><i></i><i></i><i></i><span>b2b.twojafirma.pl</span>
        <span class="shv-cart"><svg viewBox="0 0 24 24"><path d="M3 4h2l2.5 11h10L20 7H6.5" /><circle cx="9" cy="19" r="1.5" /><circle cx="17" cy="19" r="1.5" /></svg><b></b></span>
      </div>
      <div class="shv-b2b">
        <div class="shv-products">
          <div v-for="n in 4" :key="n" class="shv-product" :style="{ '--n': n }">
            <span class="shv-thumb" :style="{ '--h': n * 70 }"></span>
            <div class="flex-1 flex flex-col gap-1.5"><span class="sfv-line"></span><span class="sfv-line w-10"></span></div>
            <span class="shv-add">+</span>
          </div>
        </div>
        <ol class="shv-timeline">
          <li v-for="(step, i) in tm('heroVisuals.b2b.steps')" :key="step" :style="{ '--n': i }"><span></span>{{ step }}</li>
        </ol>
      </div>
    </div>
    <template #card>
      <div class="shv-stock">
        <span v-for="n in 5" :key="n" :style="{ '--n': n }"></span>
      </div>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()
</script>
