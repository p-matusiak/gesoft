<template>
  <VisualStage :logos="['laravel', 'vuedotjs', 'mysql', 'docker']" :toasts="tm('heroVisuals.custom.toasts')" :card-title="t('heroVisuals.custom.card')">
    <div class="shv-win shv-win--wide">
      <div class="shv-bar"><i></i><i></i><i></i><span>system.twojafirma.pl</span></div>
      <div class="shv-board">
        <div v-for="(col, c) in tm('heroVisuals.custom.columns')" :key="col" class="shv-col">
          <p class="shv-col-title"><span class="shv-col-dot" :class="`is-c${c}`"></span>{{ col }}</p>
          <div v-for="n in (c === 0 ? 2 : c === 1 ? 2 : 1)" :key="n" class="shv-task">
            <span class="sfv-line"></span><span class="sfv-line w-10"></span>
          </div>
        </div>
        <div class="shv-task shv-task--moving">
          <span class="sfv-line"></span><span class="sfv-line w-10"></span>
          <span class="shv-avatar-sm"></span>
        </div>
      </div>
    </div>
    <template #card>
      <div class="shv-sheet">
        <span v-for="n in 12" :key="n" :style="{ '--n': n }"></span>
      </div>
      <svg class="shv-arrow" viewBox="0 0 40 12"><path d="M0 6h34M28 1l6 5-6 5" /></svg>
      <span class="shv-gear">
        <svg viewBox="0 0 24 24"><path d="M12 8.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7zm9 3.5-.1-1.2 2-1.6-2-3.4-2.4.9a8 8 0 0 0-2-1.2L16 3h-4l-.4 2.5a8 8 0 0 0-2 1.2l-2.4-.9-2 3.4 2 1.6L7 12l.1 1.2-2 1.6 2 3.4 2.4-.9a8 8 0 0 0 2 1.2L12 21h4l.4-2.5a8 8 0 0 0 2-1.2l2.4.9 2-3.4-2-1.6z" transform="translate(-2 0)" /></svg>
      </span>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()
</script>
