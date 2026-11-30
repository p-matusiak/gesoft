import { reactive } from 'vue'

/**
 * Cookie consent + Google Consent Mode v2 (basic mode).
 *
 * Until the visitor clicks "Zaakceptuj" no Google script is requested at all: the consent
 * defaults are queued in dataLayer, and gtag.js / GTM are injected only after consent.
 * Strictly necessary storage (Laravel session + XSRF cookies, language choice, this decision)
 * does not need consent.
 *
 * Tag IDs come from the build env (frontend/.env.production):
 *   VITE_GA4_ID=G-...            Google Analytics 4 measurement ID (defaults to G-H1FYEL7VZC)
 *   VITE_GTM_ID=GTM-XXXXXXX       Google Tag Manager container (optional)
 *   VITE_GOOGLE_ADS_ID=AW-...     Google Ads tag (defaults to the existing GESOFT tag)
 * Configure GA4 either directly (VITE_GA4_ID) or inside GTM, not both, or page views double.
 */

export const STORAGE_KEY = 'gesoft-consent'
const CONSENT_VERSION = 1
const MAX_AGE_MS = 365 * 24 * 60 * 60 * 1000 // ask again after 12 months

const env = import.meta.env
export const tagIds = {
  ga4: env.VITE_GA4_ID || 'G-H1FYEL7VZC',
  gtm: env.VITE_GTM_ID || '',
  ads: env.VITE_GOOGLE_ADS_ID ?? 'AW-18427735488'
}

export const consentState = reactive({
  decision: null, // 'granted' | 'denied' | null
  bannerOpen: false
})

const GRANTED = {
  ad_storage: 'granted',
  ad_user_data: 'granted',
  ad_personalization: 'granted',
  analytics_storage: 'granted'
}

const DENIED = {
  ad_storage: 'denied',
  ad_user_data: 'denied',
  ad_personalization: 'denied',
  analytics_storage: 'denied'
}

let tagsLoaded = false

function gtag() {
  // gtag.js expects the Arguments object, not an array
  // eslint-disable-next-line prefer-rest-params
  window.dataLayer.push(arguments)
}

function readStored() {
  try {
    const stored = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null')
    if (!stored || stored.v !== CONSENT_VERSION || !['granted', 'denied'].includes(stored.decision)) {
      return null
    }
    if (Date.now() - stored.at > MAX_AGE_MS) {
      return null
    }
    return stored.decision
  } catch {
    return null
  }
}

function store(decision) {
  try {
    localStorage.setItem(STORAGE_KEY, JSON.stringify({ v: CONSENT_VERSION, decision, at: Date.now() }))
  } catch {
    // private mode / storage disabled: the choice lasts for this page view only
  }
}

function injectScript(src) {
  const script = document.createElement('script')
  script.async = true
  script.src = src
  document.head.appendChild(script)
}

function loadTags() {
  if (tagsLoaded) {
    return
  }
  tagsLoaded = true

  if (tagIds.gtm) {
    window.dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' })
    injectScript(`https://www.googletagmanager.com/gtm.js?id=${encodeURIComponent(tagIds.gtm)}`)
  }

  const gtagIds = [tagIds.ga4, tagIds.ads].filter(Boolean)
  if (gtagIds.length) {
    injectScript(`https://www.googletagmanager.com/gtag/js?id=${encodeURIComponent(gtagIds[0])}`)
    gtag('js', new Date())
    if (tagIds.ga4) {
      // page views are sent by trackPageView() on every route change (SPA)
      gtag('config', tagIds.ga4, { send_page_view: false })
    }
    if (tagIds.ads) {
      gtag('config', tagIds.ads)
    }
  }
  trackPageView()
}

let lastTracked = ''

/**
 * GA4 page_view for the current URL. Vue Router changes the URL without a reload and GA4 does
 * not pick that up on its own here, so this runs after each navigation (installPageViews).
 * Keep "Page changes based on browser history events" off in the GA4 stream settings,
 * otherwise route changes would be counted twice.
 */
export function trackPageView() {
  if (consentState.decision !== 'granted' || !tagIds.ga4 || !tagsLoaded) {
    return
  }
  const location = window.location.href
  if (location === lastTracked) {
    return
  }
  lastTracked = location
  gtag('event', 'page_view', {
    send_to: tagIds.ga4,
    page_location: location,
    page_title: document.title
  })
}

export function installPageViews(router) {
  // short delay so useSeo has set the final document.title for the new page
  router.afterEach((to, from, failure) => {
    if (!failure) {
      setTimeout(trackPageView, 150)
    }
  })
}

// Removes first-party Google cookies set before the visitor withdrew consent
function clearGoogleCookies() {
  const host = window.location.hostname
  const domains = ['', host, `.${host.replace(/^www\./, '')}`]
  document.cookie.split(';').map((c) => c.split('=')[0].trim()).forEach((name) => {
    if (/^(_ga|_gid|_gat|_gcl_)/.test(name)) {
      domains.forEach((domain) => {
        document.cookie = `${name}=; Max-Age=0; path=/${domain ? `; domain=${domain}` : ''}`
      })
    }
  })
}

export function grantConsent() {
  store('granted')
  consentState.decision = 'granted'
  consentState.bannerOpen = false
  gtag('consent', 'update', GRANTED)
  loadTags()
}

export function denyConsent() {
  const wasGranted = consentState.decision === 'granted'
  store('denied')
  consentState.decision = 'denied'
  consentState.bannerOpen = false
  gtag('consent', 'update', DENIED)
  if (wasGranted) {
    clearGoogleCookies()
  }
}

export function openConsentSettings() {
  consentState.bannerOpen = true
}

/** Must run before anything else touches dataLayer (called first thing in main.js). */
export function initConsent() {
  window.dataLayer = window.dataLayer || []
  gtag('consent', 'default', {
    ...DENIED,
    functionality_storage: 'granted',
    security_storage: 'granted',
    wait_for_update: 500
  })
  gtag('set', 'ads_data_redaction', true)

  const decision = readStored()
  consentState.decision = decision
  if (decision === 'granted') {
    gtag('consent', 'update', GRANTED)
    loadTags()
  } else if (decision === null) {
    consentState.bannerOpen = true
  }
}
