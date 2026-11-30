<template>
  <VisualStage :logos="['laravel', 'vuedotjs', 'postgresql', 'redis']" :toasts="tm('heroVisuals.web.toasts')" :card-title="t('heroVisuals.web.card')">
    <div class="shv-win shv-win--wide">
      <div class="shv-bar"><i></i><i></i><i></i><span>panel.twojafirma.pl</span></div>
      <div class="shv-dash">
        <aside class="shv-side">
          <span class="shv-logo"></span>
          <span v-for="n in 5" :key="n" class="shv-nav" :style="{ '--n': n }"></span>
          <span class="shv-nav-active"></span>
        </aside>
        <div class="shv-main">
          <div class="shv-kpis">
            <div v-for="n in 3" :key="n" class="shv-kpi" :style="{ '--n': n }">
              <span class="sfv-line w-10"></span>
              <span class="shv-kpi-bar"></span>
            </div>
          </div>
          <div class="shv-chart">
            <svg viewBox="0 0 300 90" preserveAspectRatio="none">
              <defs>
                <linearGradient id="shvArea" x1="0" x2="0" y1="0" y2="1">
                  <stop offset="0" stop-color="#e8197a" stop-opacity=".45" />
                  <stop offset="1" stop-color="#e8197a" stop-opacity="0" />
                </linearGradient>
              </defs>
              <path class="shv-area" d="M0 70 C30 60 50 66 80 50 S130 20 160 34 S220 60 250 26 S290 14 300 10 V90 H0Z" fill="url(#shvArea)" />
              <path class="shv-stroke" pathLength="1" d="M0 70 C30 60 50 66 80 50 S130 20 160 34 S220 60 250 26 S290 14 300 10" />
            </svg>
          </div>
          <div class="shv-rows">
            <div v-for="n in 4" :key="n" class="shv-row" :style="{ '--n': n }">
              <span class="shv-dot"></span><span class="sfv-line"></span><span class="shv-pill"></span>
            </div>
          </div>
        </div>
      </div>
    </div>
    <template #card>
      <div class="shv-toggles">
        <div v-for="(role, i) in tm('heroVisuals.web.roles')" :key="role" class="shv-toggle-row">
          <span>{{ role }}</span><span class="shv-switch" :style="{ '--n': i }"></span>
        </div>
      </div>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()
</script>
