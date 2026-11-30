import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '@/stores/auth'
import { installPortfolioViewTransitions } from './portfolioViewTransition'

const routes = [
  {
    path: '/',
    name: 'home',
    component: () => import('@/views/HomeView.vue'),
    meta: { title: 'GESOFT - Strony i aplikacje webowe' }
  },
  {
    path: '/o-nas',
    name: 'about',
    component: () => import('@/views/AboutView.vue'),
    meta: { title: 'O nas - GESOFT' }
  },
  {
    path: '/uslugi',
    name: 'services',
    component: () => import('@/views/ServicesView.vue'),
    meta: { title: 'Usługi - GESOFT' }
  },
  {
    path: '/uslugi/:slug',
    name: 'service',
    component: () => import('@/views/ServiceView.vue'),
    meta: { title: 'Usługi - GESOFT' }
  },
  {
    path: '/autor/pawel-matusiak',
    name: 'author',
    component: () => import('@/views/AuthorView.vue'),
    meta: { title: 'Paweł Matusiak - GESOFT' }
  },
  {
    path: '/technologie',
    name: 'technologies',
    component: () => import('@/views/TechnologiesView.vue'),
    meta: { title: 'Technologie - GESOFT' }
  },
  {
    path: '/technologie/laravel',
    name: 'technology-laravel',
    component: () => import('@/views/LaravelTechnologyView.vue'),
    meta: { title: 'Laravel w aplikacjach dla firm | GESOFT' }
  },
  {
    path: '/technologie/vue-primevue',
    name: 'technology-vue-primevue',
    component: () => import('@/views/VuePrimeVueTechnologyView.vue'),
    meta: { title: 'Vue.js i PrimeVue w aplikacjach dla firm | GESOFT' }
  },
  {
    path: '/portfolio',
    name: 'portfolio',
    component: () => import('@/views/PortfolioView.vue'),
    meta: { title: 'Inspiracje - GESOFT' }
  },
  {
    path: '/portfolio/:key',
    name: 'inspiration',
    component: () => import('@/views/InspirationView.vue'),
    meta: { title: 'Inspiracje - GESOFT' }
  },
  {
    path: '/kontakt',
    name: 'contact',
    component: () => import('@/views/ContactView.vue'),
    meta: { title: 'Kontakt - GESOFT' }
  },
  {
    path: '/polityka-prywatnosci',
    name: 'privacy',
    component: () => import('@/views/PrivacyPolicyView.vue'),
    meta: { title: 'Polityka prywatności | GESOFT' }
  },
  {
    path: '/aplikacje',
    name: 'apps',
    component: () => import('@/views/AppsView.vue'),
    meta: { title: 'Nasze oprogramowanie | GESOFT' }
  },
  {
    path: '/aplikacje/:slug/polityka-prywatnosci',
    name: 'app-privacy',
    component: () => import('@/views/AppDocumentView.vue'),
    meta: { title: 'Polityka prywatności | GESOFT', document: 'privacy' }
  },
  {
    path: '/aplikacje/:slug/regulamin',
    name: 'app-terms',
    component: () => import('@/views/AppDocumentView.vue'),
    meta: { title: 'Regulamin | GESOFT', document: 'terms' }
  },
  {
    path: '/aplikacje/:slug',
    name: 'app',
    component: () => import('@/views/AppView.vue'),
    meta: { title: 'Aplikacja | GESOFT' }
  },
  {
    path: '/admin',
    name: 'admin-login',
    component: () => import('@/views/admin/LoginView.vue'),
    meta: { title: 'Logowanie - Panel Admina' }
  },
  {
    path: '/admin/dashboard',
    name: 'admin-dashboard',
    component: () => import('@/views/admin/DashboardView.vue'),
    meta: { title: 'Dashboard - Panel Admina', requiresAuth: true }
  },
  {
    path: '/admin/requests',
    name: 'admin-requests',
    component: () => import('@/views/admin/RequestsView.vue'),
    meta: { title: 'Zapytania - Panel Admina', requiresAuth: true }
  },
  {
    path: '/:pathMatch(.*)*',
    name: 'not-found',
    component: () => import('@/views/NotFoundView.vue'),
    meta: { title: '404 - Strona nie znaleziona | GESOFT' }
  }
]

const router = createRouter({
  history: createWebHistory(),
  routes,
  scrollBehavior(to, from, savedPosition) {
    if (savedPosition) {
      return savedPosition
    }
    // query-only changes (e.g. portfolio filter ?kategoria=) keep the scroll position
    if (to.path === from.path && to.hash === from.hash) {
      return false
    }
    return { top: 0 }
  }
})

router.beforeEach((to, from, next) => {
  document.title = to.meta.title || 'GESOFT'

  if (to.meta.requiresAuth) {
    const authStore = useAuthStore()
    if (!authStore.isAuthenticated) {
      next({ name: 'admin-login' })
      return
    }
  }

  next()
})

installPortfolioViewTransitions(router)

export default router
