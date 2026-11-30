<template>
  <VisualStage :logos="['laravel', 'vuedotjs', 'php', 'primevue']" :toasts="tm('heroVisuals.stack.toasts')" :card-title="t('heroVisuals.stack.card')" card-right>
    <div class="shv-win shv-win--wide shv-editor">
      <div class="shv-bar shv-tabs">
        <i></i><i></i><i></i>
        <span class="shv-tab is-active">OrderController.php</span>
        <span class="shv-tab">OrderList.vue</span>
      </div>
      <div class="shv-code">
        <div v-for="(line, i) in code" :key="i" class="shv-code-line" :style="{ '--n': i, '--indent': line.indent }">
          <span class="shv-ln">{{ i + 1 }}</span>
          <span v-for="(tok, k) in line.tokens" :key="k" class="shv-tok" :class="`is-${tok[0]}`" :style="{ '--w': tok[1] }"></span>
        </div>
        <span class="shv-caret"></span>
      </div>
      <div class="shv-term">
        <p><span class="shv-prompt">$</span> php artisan test</p>
        <p class="shv-term-ok">✓ {{ t('heroVisuals.stack.passed') }}</p>
      </div>
    </div>
    <template #card>
      <div class="shv-shield">
        <svg viewBox="0 0 24 24"><path d="M12 3l8 3v6c0 4.5-3.4 8.3-8 9-4.6-.7-8-4.5-8-9V6z" /><path d="M8.5 12l2.5 2.5 4.5-5" /></svg>
        <div class="flex flex-col gap-1.5 w-16"><span class="sfv-line w-16"></span><span class="sfv-line w-10"></span></div>
      </div>
    </template>
  </VisualStage>
</template>

<script setup>
import { useI18n } from 'vue-i18n'
import VisualStage from './VisualStage.vue'

const { t, tm } = useI18n()

// abstract code: [token colour, width in px]
const code = [
  { indent: 0, tokens: [['kw', 46], ['fn', 90], ['p', 30]] },
  { indent: 1, tokens: [['kw', 40], ['var', 70], ['p', 18], ['fn', 60]] },
  { indent: 1, tokens: [['fn', 54], ['str', 96]] },
  { indent: 2, tokens: [['var', 64], ['p', 14], ['str', 70]] },
  { indent: 1, tokens: [['kw', 52], ['var', 84]] },
  { indent: 0, tokens: [['p', 14]] },
  { indent: 0, tokens: [['kw', 60], ['fn', 74], ['p', 22]] },
  { indent: 1, tokens: [['var', 58], ['fn', 92]] }
]
</script>
