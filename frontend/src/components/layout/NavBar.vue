<template>
  <nav
    class="gx-nav fixed top-0 left-0 right-0 z-50 transition-all duration-300 ease-out"
    role="navigation"
    aria-label="Nawigacja główna"
    :class="[
      isHidden ? '-translate-y-full lg:translate-y-0' : 'translate-y-0',
      isScrolled || isMobileMenuOpen
        ? 'bg-[#07080f]/85 backdrop-blur-xl border-b border-white/10 shadow-[0_10px_40px_-20px_rgba(0,0,0,.8)]'
        : 'bg-[#07080f]/40 backdrop-blur-md border-b border-white/5'
    ]"
  >
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
      <div class="flex items-center justify-between py-3 sm:py-3.5">
        <router-link to="/" class="flex items-center gap-3" aria-label="GESOFT - Strony i aplikacje webowe">
          <img
            src="/logo-icon.png"
            alt=""
            class="h-9 w-auto drop-shadow-[0_0_14px_rgba(255,61,46,.55)]"
            width="34"
            height="36"
          />
          <span class="gx-wordmark text-[21px]">GESOFT</span>
        </router-link>

        <!-- Desktop Navigation -->
        <div class="hidden lg:flex items-center space-x-6 xl:space-x-8">
          <template v-for="link in navLinks" :key="link.path">
            <div
              v-if="link.path === '/uslugi'"
              class="gx-subnav relative flex items-center gap-1"
              @mouseenter="openServices"
              @mouseleave="closeServicesSoon"
              @focusout="onServicesFocusOut"
              @keydown.esc="closeServices(true)"
            >
              <router-link :to="link.path" class="gx-nav-a" :class="{ 'is-active': isActive(link.path) }">
                {{ $t(link.i18nKey) }}
              </router-link>
              <button
                ref="servicesToggle"
                type="button"
                class="p-1 -mr-1 text-[#c9cde0] hover:text-white transition-colors"
                :aria-expanded="isServicesOpen"
                aria-controls="nav-services-menu"
                :aria-label="$t('nav.servicesMenu')"
                @click="isServicesOpen ? closeServices() : openServices()"
              >
                <svg class="w-4 h-4 transition-transform" :class="{ 'rotate-180': isServicesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
              </button>
              <transition
                enter-active-class="transition-all duration-150 ease-out"
                leave-active-class="transition-all duration-100 ease-in"
                enter-from-class="opacity-0 -translate-y-1"
                leave-to-class="opacity-0 -translate-y-1"
              >
                <div
                  v-show="isServicesOpen"
                  id="nav-services-menu"
                  class="absolute left-1/2 top-full -translate-x-1/2 pt-3 w-72"
                  data-testid="nav-services-menu"
                >
                  <div class="bg-[#11121f] border border-white/10 rounded-xl shadow-2xl overflow-hidden py-2">
                    <ul>
                      <li v-for="item in serviceLinks" :key="item.slug">
                        <router-link
                          :to="`/uslugi/${item.slug}`"
                          class="block px-4 py-2.5 text-[15px] text-[#c9cde0] hover:text-white hover:bg-white/5 focus-visible:bg-white/10 focus-visible:text-white outline-none transition-colors"
                          :class="{ '!text-white bg-white/10': route.path === `/uslugi/${item.slug}` }"
                          @click="closeServices()"
                        >
                          {{ item.navLabel }}
                        </router-link>
                      </li>
                      <li class="border-t border-white/10 mt-1 pt-1">
                        <router-link
                          to="/uslugi"
                          class="block px-4 py-2.5 text-[15px] font-semibold text-white hover:bg-white/5 focus-visible:bg-white/10 outline-none"
                          @click="closeServices()"
                        >
                          {{ $t('nav.allServices') }} →
                        </router-link>
                      </li>
                    </ul>
                  </div>
                </div>
              </transition>
            </div>
            <router-link
              v-else
              :to="link.path"
              class="gx-nav-a"
              :class="{ 'is-active': isActive(link.path) }"
            >
              {{ $t(link.i18nKey) }}
            </router-link>
          </template>

          <!-- Language Switcher -->
          <div class="relative">
            <button
              @click="isLangMenuOpen = !isLangMenuOpen"
              class="flex items-center space-x-1 text-[#c9cde0] hover:text-white transition-colors duration-200 font-medium"
            >
              <span>{{ currentLocale === 'pl' ? 'PL' : 'EN' }}</span>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>
            <transition
              enter-active-class="transition-all duration-150 ease-out"
              leave-active-class="transition-all duration-100 ease-in"
              enter-from-class="opacity-0 scale-95"
              leave-to-class="opacity-0 scale-95"
            >
              <div
                v-if="isLangMenuOpen"
                class="absolute right-0 mt-3 w-32 bg-[#11121f]/95 backdrop-blur-xl border border-white/10 rounded-xl shadow-2xl overflow-hidden"
              >
                <button
                  @click="changeLocale('pl')"
                  class="w-full px-4 py-2.5 text-left text-[#c9cde0] hover:bg-white/5 hover:text-white transition-colors"
                  :class="{ '!text-white bg-white/10': currentLocale === 'pl' }"
                >
                  Polski
                </button>
                <button
                  @click="changeLocale('en')"
                  class="w-full px-4 py-2.5 text-left text-[#c9cde0] hover:bg-white/5 hover:text-white transition-colors"
                  :class="{ '!text-white bg-white/10': currentLocale === 'en' }"
                >
                  English
                </button>
              </div>
            </transition>
          </div>

          <router-link to="/kontakt" class="gx-btn !min-h-[44px] !px-5 text-[15px]">
            {{ $t('nav.contact') }}
          </router-link>
        </div>

        <!-- Mobile Menu Button -->
        <button
          @click="isMobileMenuOpen = !isMobileMenuOpen"
          class="lg:hidden p-2.5 -mr-2.5 text-white hover:text-[#ff8a7f]"
          :aria-expanded="isMobileMenuOpen"
          aria-controls="mobile-menu"
          aria-label="Otwórz menu nawigacji"
        >
          <svg v-if="!isMobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
          <svg v-else class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
    </div>

    <!-- Mobile Menu -->
    <transition
      enter-active-class="transition-all duration-200 ease-out"
      leave-active-class="transition-all duration-150 ease-in"
      enter-from-class="opacity-0 -translate-y-2"
      leave-to-class="opacity-0 -translate-y-2"
    >
      <div v-if="isMobileMenuOpen" id="mobile-menu" class="lg:hidden border-t border-white/10">
        <div class="px-4 py-4 space-y-2">
          <template v-for="link in navLinks" :key="link.path">
            <div v-if="link.path === '/uslugi'">
              <div class="flex items-center gap-1">
                <router-link
                  :to="link.path"
                  class="flex-1 block px-4 py-2.5 text-[#c9cde0] hover:text-white hover:bg-white/5 rounded-lg transition-colors"
                  :class="{ '!text-white bg-white/10': isActive(link.path) }"
                  @click="isMobileMenuOpen = false"
                >
                  {{ $t(link.i18nKey) }}
                </router-link>
                <button
                  type="button"
                  class="p-3 text-[#c9cde0] hover:text-white rounded-lg hover:bg-white/5"
                  :aria-expanded="isMobileServicesOpen"
                  aria-controls="mobile-services-menu"
                  :aria-label="$t('nav.servicesMenu')"
                  @click="isMobileServicesOpen = !isMobileServicesOpen"
                >
                  <svg class="w-5 h-5 transition-transform" :class="{ 'rotate-180': isMobileServicesOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                  </svg>
                </button>
              </div>
              <ul v-show="isMobileServicesOpen" id="mobile-services-menu" class="ml-4 mt-1 mb-2 pl-3 border-l border-white/10 space-y-1">
                <li v-for="item in serviceLinks" :key="item.slug">
                  <router-link
                    :to="`/uslugi/${item.slug}`"
                    class="block px-3 py-2 text-[15px] text-[#a9aec8] hover:text-white hover:bg-white/5 rounded-lg transition-colors"
                    :class="{ '!text-white bg-white/10': route.path === `/uslugi/${item.slug}` }"
                    @click="isMobileMenuOpen = false"
                  >
                    {{ item.navLabel }}
                  </router-link>
                </li>
              </ul>
            </div>
            <router-link
              v-else
              :to="link.path"
              class="block px-4 py-2.5 text-[#c9cde0] hover:text-white hover:bg-white/5 rounded-lg transition-colors"
              :class="{ '!text-white bg-white/10': isActive(link.path) }"
              @click="isMobileMenuOpen = false"
            >
              {{ $t(link.i18nKey) }}
            </router-link>
          </template>

          <!-- Mobile Language Switcher -->
          <div class="flex px-4 py-2 space-x-2">
            <button
              @click="changeLocale('pl'); isMobileMenuOpen = false"
              class="px-4 py-2 rounded-lg text-sm transition-colors"
              :class="currentLocale === 'pl' ? 'bg-gradient-to-r from-[#ff3d2e] to-[#7b5cff] text-white' : 'bg-white/10 text-[#c9cde0] hover:text-white'"
            >
              PL
            </button>
            <button
              @click="changeLocale('en'); isMobileMenuOpen = false"
              class="px-4 py-2 rounded-lg text-sm transition-colors"
              :class="currentLocale === 'en' ? 'bg-gradient-to-r from-[#ff3d2e] to-[#7b5cff] text-white' : 'bg-white/10 text-[#c9cde0] hover:text-white'"
            >
              EN
            </button>
          </div>

          <router-link
            to="/kontakt"
            class="gx-btn w-full"
            @click="isMobileMenuOpen = false"
          >
            {{ $t('nav.contact') }}
          </router-link>
        </div>
      </div>
    </transition>
  </nav>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted } from 'vue'
import { useI18n } from 'vue-i18n'
import { useRoute, useRouter } from 'vue-router'
import { serviceList } from '@/data/services'

const { locale } = useI18n()
const route = useRoute()
const router = useRouter()

const isScrolled = ref(false)
const isHidden = ref(false)
const isMobileMenuOpen = ref(false)
const isLangMenuOpen = ref(false)
const isServicesOpen = ref(false)
const isMobileServicesOpen = ref(false)
const servicesToggle = ref(null)
let lastScrollY = 0
let servicesCloseTimer = 0

const serviceLinks = computed(() => serviceList(locale.value))

const openServices = () => {
  clearTimeout(servicesCloseTimer)
  isServicesOpen.value = true
}

const closeServices = (returnFocus = false) => {
  clearTimeout(servicesCloseTimer)
  isServicesOpen.value = false
  if (returnFocus) {
    // template ref inside v-for resolves to an array
    const toggle = Array.isArray(servicesToggle.value) ? servicesToggle.value[0] : servicesToggle.value
    toggle?.focus()
  }
}

const closeServicesSoon = () => {
  clearTimeout(servicesCloseTimer)
  servicesCloseTimer = setTimeout(() => { isServicesOpen.value = false }, 180)
}

// Close when keyboard focus leaves the services group
const onServicesFocusOut = (event) => {
  if (!event.currentTarget.contains(event.relatedTarget)) {
    isServicesOpen.value = false
  }
}

const currentLocale = computed(() => locale.value)

const navLinks = [
  { i18nKey: 'nav.home', path: '/' },
  { i18nKey: 'nav.about', path: '/o-nas' },
  { i18nKey: 'nav.services', path: '/uslugi' },
  { i18nKey: 'nav.technologies', path: '/technologie' },
  { i18nKey: 'nav.portfolio', path: '/portfolio' },
  { i18nKey: 'nav.apps', path: '/aplikacje' },
]

const isActive = (path) => {
  if (path === '/') {
    return route.path === '/'
  }
  return route.path === path || route.path.startsWith(`${path}/`)
}

const changeLocale = (newLocale) => {
  locale.value = newLocale
  localStorage.setItem('locale', newLocale)
  isLangMenuOpen.value = false
  const query = { ...route.query }
  if (newLocale === 'en') {
    query.lang = 'en'
  } else {
    delete query.lang
  }
  router.replace({ path: route.path, query })
}

const handleScroll = () => {
  const y = window.scrollY
  isScrolled.value = y > 8

  if (isMobileMenuOpen.value || y < 16) {
    isHidden.value = false
    lastScrollY = y
    return
  }

  const delta = y - lastScrollY
  if (delta > 6) {
    isHidden.value = true
  } else if (delta < -6) {
    isHidden.value = false
  }
  lastScrollY = y
}

const handleClickOutside = (event) => {
  if (isLangMenuOpen.value && !event.target.closest('.relative')) {
    isLangMenuOpen.value = false
  }
}

watch(
  () => route.fullPath,
  () => {
    isHidden.value = false
    isMobileMenuOpen.value = false
    isServicesOpen.value = false
  }
)

onMounted(() => {
  lastScrollY = window.scrollY
  window.addEventListener('scroll', handleScroll, { passive: true })
  document.addEventListener('click', handleClickOutside)
})

onUnmounted(() => {
  window.removeEventListener('scroll', handleScroll)
  document.removeEventListener('click', handleClickOutside)
  clearTimeout(servicesCloseTimer)
})
</script>
