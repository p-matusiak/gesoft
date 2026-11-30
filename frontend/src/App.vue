<template>
  <div class="min-h-screen flex flex-col" :class="{ 'gx-theme': !isAdminRoute }">
    <NavBar v-if="!isAdminRoute" />
    <main id="main-content" class="flex-grow" role="main">
      <router-view v-slot="{ Component }">
        <transition
          name="fade"
          mode="out-in"
          :css="!viewTransitionState.active"
          :on-leave="viewTransitionState.active ? deferLeave : undefined"
        >
          <component :is="Component" />
        </transition>
      </router-view>
    </main>
    <Footer v-if="!isAdminRoute" />
    <SalesChat v-if="!isAdminRoute" />
    <ExitIntentPopup v-if="!isAdminRoute" />
    <CookieConsent v-if="!isAdminRoute" />
  </div>
</template>

<script setup>
import { computed } from 'vue'
import { useRoute } from 'vue-router'
import NavBar from '@/components/layout/NavBar.vue'
import Footer from '@/components/layout/Footer.vue'
import SalesChat from '@/components/common/SalesChat.vue'
import ExitIntentPopup from '@/components/common/ExitIntentPopup.vue'
import CookieConsent from '@/components/common/CookieConsent.vue'
import { useSeo } from '@/composables/useSeo'
import { viewTransitionState } from '@/router/portfolioViewTransition'

// During a view transition the browser animates the swap, so the route fade is skipped.
// `done` must not run synchronously inside the patch (out-in would re-render mid-patch).
const deferLeave = (el, done) => setTimeout(done, 0)

const route = useRoute()

// Initialize SEO - automatically updates on route/locale change
useSeo()

const isAdminRoute = computed(() => {
  return route.path.startsWith('/admin')
})

</script>

<style>
.fade-enter-active,
.fade-leave-active {
  transition: opacity 0.3s ease;
}

.fade-enter-from,
.fade-leave-to {
  opacity: 0;
}
</style>
