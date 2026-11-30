<template>
  <VisualStage :logos="['android', 'kotlin', 'jetpackcompose', 'firebase']" :toasts="tm('heroVisuals.android.toasts')" :card-title="t('heroVisuals.android.card')">
    <div class="sfv-phone shv-phone">
      <div class="sfv-notch"></div>
      <div class="sfv-screen shv-map">
        <svg class="shv-roads" viewBox="0 0 230 480" preserveAspectRatio="xMidYMid slice">
          <path d="M-10 120 H240 M-10 260 H240 M-10 380 H240 M60 -10 V500 M170 -10 V500 M-10 40 L240 200" />
          <path class="shv-route" pathLength="1" d="M60 400 V260 H170 V120 L210 90" />
        </svg>
        <span class="shv-pin shv-pin--start"></span>
        <span class="shv-pin shv-pin--end"></span>
        <span class="shv-car"></span>
        <div class="shv-sheet-ui">
          <span class="sfv-line w-16"></span>
          <div class="shv-status">
            <span v-for="(s, i) in tm('heroVisuals.android.statuses')" :key="s" class="shv-status-item" :style="{ '--n': i }">{{ s }}</span>
          </div>
          <div class="shv-actions">
            <span class="shv-act"><svg viewBox="0 0 24 24"><path d="M4 8h3l2-3h6l2 3h3v11H4z" /><circle cx="12" cy="13" r="3.5" /></svg></span>
            <span class="shv-act"><svg viewBox="0 0 24 24"><path d="M3 17c3-6 5 2 8-3s4 4 7 0 2-2 3-1" /></svg></span>
            <span class="shv-act"><svg viewBox="0 0 24 24"><path d="M12 21s7-6.5 7-12a7 7 0 0 0-14 0c0 5.5 7 12 7 12z" /><circle cx="12" cy="9" r="2.5" /></svg></span>
          </div>
        </div>
      </div>
    </div>
    <template #card>
      <div class="shv-sync">
        <svg viewBox="0 0 24 24"><path d="M20 12a8 8 0 0 1-14 5.3M4 12a8 8 0 0 1 14-5.3M18 3v4h-4M6 21v-4h4" /></svg>
        <span class="sfv-line w-16"></span>
      </div>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()
</script>
