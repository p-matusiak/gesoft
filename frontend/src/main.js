import { createApp } from 'vue'
import { initConsent, installPageViews } from './services/consent'
import { createPinia } from 'pinia'
import App from './App.vue'
import router from './router'
import i18n from './i18n'
import './assets/main.css'
// Loaded separately so Tailwind's @apply in main.css never copies these remap rules into component classes
import './assets/theme-dark.css'
import './assets/portfolio-fx.css'
import './assets/service-fx.css'
import './assets/service-visuals.css'

// Consent Mode defaults must be queued before any Google tag can load
initConsent()

const app = createApp(App)

app.use(createPinia())
app.use(router)
installPageViews(router)
app.use(i18n)

app.mount('#app')
