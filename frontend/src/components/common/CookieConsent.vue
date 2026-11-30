<template>
  <transition
    enter-active-class="transition duration-300 ease-out"
    leave-active-class="transition duration-200 ease-in"
    enter-from-class="opacity-0 translate-y-4"
    leave-to-class="opacity-0 translate-y-4"
  >
    <section
      v-if="consentState.bannerOpen"
      class="cc fixed inset-x-3 bottom-3 sm:inset-x-auto sm:left-5 sm:bottom-5 z-[60] sm:max-w-md"
      role="region"
      :aria-label="$t('cookies.title')"
      data-testid="cookie-banner"
    >
      <h2 class="text-base font-bold text-white mb-2">{{ $t('cookies.title') }}</h2>
      <p class="text-sm text-[#c9cde0] leading-relaxed mb-3">{{ $t('cookies.body') }}</p>
      <router-link to="/polityka-prywatnosci" class="inline-block text-sm text-white underline underline-offset-2 hover:text-[#ff8a7f] mb-4">
        {{ $t('cookies.policy') }}
      </router-link>
      <div class="flex gap-3">
        <button type="button" class="gx-ghost flex-1 !min-h-[44px]" data-testid="cookie-reject" @click="denyConsent">
          {{ $t('cookies.reject') }}
        </button>
        <button type="button" class="gx-btn flex-1 !min-h-[44px]" data-testid="cookie-accept" @click="grantConsent">
          {{ $t('cookies.accept') }}
        </button>
      </div>
    </section>
  </transition>
</template>

<script setup>
import { consentState, grantConsent, denyConsent } from '@/services/consent'
</script>

<style scoped>
.cc {
  padding: 1.25rem 1.25rem 1.25rem;
  border-radius: 18px;
  border: 1px solid rgba(255, 255, 255, 0.12);
  background: rgba(17, 18, 31, 0.96);
  backdrop-filter: blur(16px);
  box-shadow: 0 24px 70px -20px rgba(0, 0, 0, 0.85);
}
</style>
