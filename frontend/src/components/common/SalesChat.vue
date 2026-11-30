<template>
  <div class="fixed bottom-4 right-4 sm:bottom-6 sm:right-6 z-50">
    <transition name="chat-pop">
    <section v-if="open" id="sales-chat" role="dialog" :aria-label="copy.title" class="chat-panel relative mb-3 w-[calc(100vw-2rem)] sm:w-96 max-h-[calc(100dvh-7rem)] flex flex-col rounded-2xl overflow-hidden text-[#e4e6f2]" @keydown.esc="close">
      <header class="relative flex items-center justify-between gap-3 px-5 py-4 border-b border-white/10 overflow-hidden">
        <div class="chat-header-glow" aria-hidden="true"></div>
        <div class="relative flex items-center gap-3">
          <span class="chat-avatar" aria-hidden="true">
            <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.8"><path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z" /></svg>
          </span>
          <div><h2 class="font-semibold !text-white leading-tight">{{ copy.title }}</h2><p class="text-xs text-[#a9aec8] mt-0.5 flex items-center gap-1.5"><span class="chat-online" aria-hidden="true"></span>{{ copy.subtitle }}</p></div>
        </div>
        <button type="button" :aria-label="copy.close" class="relative h-10 w-10 flex items-center justify-center rounded-lg text-[#c9cde0] hover:text-white hover:bg-white/10 transition-colors focus-visible:outline focus-visible:outline-2 focus-visible:outline-white" @click="close">
          <svg aria-hidden="true" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
      </header>
      <div ref="feed" role="log" aria-live="polite" :aria-label="copy.title" class="chat-feed overflow-y-auto p-4 space-y-4 min-h-32 max-h-[45dvh]">
        <p class="text-sm leading-relaxed rounded-2xl rounded-tl-sm p-3.5 bg-white/[.06] border border-white/[.08]">{{ copy.welcome }}</p>
        <div v-if="!messages.length" class="flex flex-wrap gap-2">
          <button v-for="question in copy.questions" :key="question" type="button" class="chat-chip text-xs rounded-full px-3.5 py-2 text-[#f4f5fb]" @click="send(question)">{{ question }}</button>
        </div>
        <div v-for="(message, i) in messages" :key="i" :class="message.role === 'user' ? 'chat-user ml-7 rounded-2xl rounded-br-sm text-white' : 'mr-3 rounded-2xl rounded-tl-sm bg-white/[.06] border border-white/[.08]'" class="p-3.5 text-sm leading-relaxed">
          <p class="text-xs font-semibold mb-1" :class="message.role === 'user' ? 'text-white/80' : 'text-[#a9aec8]'">{{ message.role === 'user' ? copy.you : copy.assistant }}</p>
          <p class="whitespace-pre-wrap break-words">{{ message.content }}</p>
          <div v-if="message.links?.length" class="flex flex-col gap-2 mt-3">
            <router-link v-for="link in message.links" :key="link.path" :to="{ path: link.path, query: locale === 'en' ? { lang: 'en' } : {} }" class="font-semibold text-[#ff8a7f] hover:text-white underline underline-offset-2" @click="close">{{ link.title }} →</router-link>
          </div>
        </div>
        <div v-if="busy" role="status" :aria-label="copy.wait" class="chat-typing flex items-end gap-2 py-1">
          <span aria-hidden="true" class="chat-avatar !h-7 !w-7">
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="1.6"><path d="m12 3 2.5 6.5L21 12l-6.5 2.5L12 21l-2.5-6.5L3 12l6.5-2.5L12 3Z" /></svg>
          </span>
          <div class="rounded-2xl rounded-bl-sm border border-white/[.08] bg-white/[.06] px-4 py-3">
            <p class="mb-2 text-xs font-medium text-[#a9aec8]">{{ copy.assistant }}</p>
            <span aria-hidden="true" class="flex h-4 items-center gap-1.5">
              <span v-for="dot in 3" :key="dot" class="chat-typing-dot h-2 w-2 rounded-full" :style="{ animationDelay: `${(dot - 1) * 160}ms` }"></span>
            </span>
          </div>
          <span class="sr-only">{{ copy.wait }}</span>
        </div>
        <div v-if="error" role="alert" class="text-sm text-[#ff8a7f] rounded-xl bg-[#ff3d2e]/10 border border-[#ff3d2e]/30 p-3"><p>{{ error }}</p><button type="button" class="underline mt-2 text-white" :disabled="busy" @click="retry">{{ copy.retry }}</button></div>
      </div>
      <footer class="border-t border-white/10 p-4 bg-black/20">
        <p class="text-xs text-[#8f94ad] mb-3">{{ copy.privacy }}</p>
        <form class="flex gap-2" @submit.prevent="send(draft)">
          <label for="sales-question" class="sr-only">{{ copy.placeholder }}</label>
          <input id="sales-question" ref="input" v-model="draft" maxlength="800" :disabled="busy" autocomplete="off" :placeholder="copy.placeholder" class="chat-input min-w-0 flex-1 rounded-xl px-3.5 py-2.5 text-base text-white placeholder-[#8f94ad]" />
          <button type="submit" :disabled="busy || !draft.trim()" class="gx-btn !min-h-[46px] !px-4 !rounded-xl disabled:opacity-50 disabled:cursor-not-allowed">{{ copy.send }}</button>
        </form>
        <div class="mt-3 flex justify-between text-xs"><router-link to="/kontakt" class="text-[#ff8a7f] hover:text-white underline" @click="close">{{ copy.contact }}</router-link><button type="button" :disabled="busy" class="text-[#a9aec8] hover:text-white underline disabled:opacity-50" @click="reset">{{ copy.reset }}</button></div>
      </footer>
    </section>
    </transition>
    <button ref="trigger" type="button" :aria-expanded="open" aria-controls="sales-chat" class="chat-trigger gx-btn ml-auto !rounded-full !px-5 !min-h-[50px]" @click="toggle">
      <svg aria-hidden="true" class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M21 11.5a8.4 8.4 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.4 8.4 0 0 1-3.8-.9L3 21l1.9-5.7a8.4 8.4 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.4 8.4 0 0 1 3.8-.9h.5a8.5 8.5 0 0 1 8 8v.5Z"/></svg>
      {{ open ? copy.close : copy.button }}
    </button>
  </div>
</template>

<script setup>
import { computed, nextTick, onBeforeUnmount, onMounted, ref } from 'vue'
import { useI18n } from 'vue-i18n'
const { locale } = useI18n()
const open = ref(false), busy = ref(false), draft = ref(''), error = ref(''), messages = ref([])
const feed = ref(null), input = ref(null), trigger = ref(null)
let controller
let welcomeTimer
let welcomeSound
let soundPending = false
const welcomeKey = 'gesoft-chat-welcomed'

function stopSoundRetry() {
  document.removeEventListener('pointerdown', retryWelcomeSound)
  document.removeEventListener('keydown', retryWelcomeSound)
}
function retryWelcomeSound() {
  if (!soundPending || !open.value) return
  soundPending = false
  stopSoundRetry()
  welcomeSound?.play().catch(() => {})
}
function playWelcomeSound() {
  welcomeSound = new Audio('/audio/chat-ding.wav')
  welcomeSound.volume = 0.35
  welcomeSound.play().catch(() => {
    if (!open.value) return
    soundPending = true
    document.addEventListener('pointerdown', retryWelcomeSound)
    document.addEventListener('keydown', retryWelcomeSound)
  })
}
onMounted(() => {
  try { if (sessionStorage.getItem(welcomeKey)) return } catch {}
  welcomeTimer = setTimeout(() => {
    if (document.hidden) {
      document.addEventListener('visibilitychange', welcomeWhenVisible)
      return
    }
    welcomeWhenVisible()
  }, 1200)
})
function welcomeWhenVisible() {
  if (document.hidden) return
  document.removeEventListener('visibilitychange', welcomeWhenVisible)
  try { sessionStorage.setItem(welcomeKey, '1') } catch {}
  open.value = true
  scroll()
  playWelcomeSound()
}
const copy = computed(() => locale.value === 'en' ? {
  title: 'GESOFT assistant', subtitle: 'AI · Find software for your business', button: 'Ask about our services', close: 'Close chat', welcome: 'Hello! How can I help you? I can introduce our services and help you choose software for your business.', questions: ['I need a website', 'I want to automate work', 'Tell me about Warun PG'], you: 'You', assistant: 'AI assistant', wait: 'Preparing a reply…', privacy: 'Messages are sent to Groq to generate AI replies. Do not share confidential or personal information. AI may make mistakes.', placeholder: 'What do you need?', send: 'Send', contact: 'Contact a person', reset: 'Clear chat', retry: 'Try again', unavailable: 'Chat is temporarily unavailable. Please use the contact form.', limited: 'Too many messages in a short time. Please wait a minute and try again.'
} : {
  title: 'Asystent GESOFT', subtitle: 'AI · Dobierz oprogramowanie dla firmy', button: 'Zapytaj o ofertę', close: 'Zamknij czat', welcome: 'Dzień dobry! W czym mogę pomóc? Chętnie przedstawię ofertę i pomogę dobrać oprogramowanie dla Twojej firmy.', questions: ['Potrzebuję strony internetowej', 'Chcę zautomatyzować pracę', 'Opowiedz o Warun PG'], you: 'Ty', assistant: 'Asystent AI', wait: 'Przygotowuję odpowiedź…', privacy: 'Wiadomości są przesyłane do Groq w celu wygenerowania odpowiedzi AI. Nie podawaj danych osobowych ani poufnych informacji. AI może się mylić.', placeholder: 'Czego potrzebujesz?', send: 'Wyślij', contact: 'Kontakt z człowiekiem', reset: 'Wyczyść rozmowę', retry: 'Spróbuj ponownie', unavailable: 'Czat jest chwilowo niedostępny. Skorzystaj z formularza kontaktowego.', limited: 'Wysłano zbyt wiele wiadomości w krótkim czasie. Odczekaj minutę i spróbuj ponownie.'
})
async function scroll() { await nextTick(); if (feed.value) feed.value.scrollTop = feed.value.scrollHeight }
async function toggle() { clearTimeout(welcomeTimer); document.removeEventListener('visibilitychange', welcomeWhenVisible); try { sessionStorage.setItem(welcomeKey, '1') } catch {} if (open.value) return close(); open.value = true; await nextTick(); input.value?.focus(); scroll() }
function close() { soundPending = false; stopSoundRetry(); welcomeSound?.pause(); open.value = false; nextTick(() => trigger.value?.focus()) }
function reset() { messages.value = []; error.value = ''; draft.value = ''; input.value?.focus() }
async function send(text) {
  if (busy.value || !text.trim()) return
  if (error.value) messages.value.pop()
  error.value = ''
  messages.value.push({ role: 'user', content: text.trim().slice(0, 800) })
  draft.value = ''
  await request()
}
async function retry() { if (busy.value) return; error.value = ''; await request() }
async function request() {
  busy.value = true; scroll()
  controller = new AbortController()
  const timer = setTimeout(() => controller.abort(), 50000)
  try {
    const history = messages.value.slice(-7).map(({ role, content }) => ({ role, content: content.slice(0, 800) }))
    const csrfResponse = await fetch('/sanctum/csrf-cookie', { credentials: 'same-origin', headers: { Accept: 'application/json' }, signal: controller.signal })
    if (!csrfResponse.ok) throw new Error(copy.value.unavailable)
    const csrfCookie = document.cookie.split('; ').find(cookie => cookie.startsWith('XSRF-TOKEN='))
    if (!csrfCookie) throw new Error(copy.value.unavailable)
    const csrfToken = decodeURIComponent(csrfCookie.slice('XSRF-TOKEN='.length))
    const response = await fetch('/api/chat', { method: 'POST', credentials: 'same-origin', headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-XSRF-TOKEN': csrfToken, 'X-Chat-Stream': '1' }, body: JSON.stringify({ messages: history, locale: locale.value === 'en' ? 'en' : 'pl' }), signal: controller.signal })
    if (!response.ok) throw new Error(response.status === 429 ? copy.value.limited : copy.value.unavailable)
    const data = await response.json()
    if (typeof data.reply !== 'string') throw new Error(copy.value.unavailable)
    messages.value.push({ role: 'assistant', content: data.reply, links: data.links })
  } catch (e) { error.value = e.name === 'AbortError' ? copy.value.unavailable : e.message }
  finally { clearTimeout(timer); busy.value = false; scroll(); nextTick(() => input.value?.focus()) }
}
onBeforeUnmount(() => {
  controller?.abort()
  clearTimeout(welcomeTimer)
  document.removeEventListener('visibilitychange', welcomeWhenVisible)
  soundPending = false
  stopSoundRetry()
  welcomeSound?.pause()
})
</script>

<style scoped>
.chat-panel {
  background: linear-gradient(170deg, rgba(22, 18, 39, .96), rgba(9, 10, 20, .97));
  border: 1px solid rgba(255, 255, 255, .12);
  box-shadow: 0 30px 80px -20px rgba(0, 0, 0, .8), 0 0 60px -20px rgba(123, 92, 255, .45);
  backdrop-filter: blur(20px);
  -webkit-backdrop-filter: blur(20px);
}
.chat-panel::before {
  content: '';
  position: absolute;
  inset: 0 0 auto 0;
  height: 2px;
  background: linear-gradient(90deg, var(--gx-a), var(--gx-b), var(--gx-c));
  z-index: 2;
}
.chat-header-glow {
  position: absolute;
  inset: -40px -20px auto auto;
  width: 220px;
  height: 140px;
  background: radial-gradient(circle, rgba(232, 25, 122, .35), transparent 70%);
  filter: blur(20px);
  pointer-events: none;
}
.chat-avatar {
  display: flex;
  flex-shrink: 0;
  height: 2.5rem;
  width: 2.5rem;
  align-items: center;
  justify-content: center;
  border-radius: 9999px;
  background: linear-gradient(135deg, var(--gx-a), var(--gx-b) 55%, var(--gx-c));
  box-shadow: 0 8px 24px -8px var(--gx-b);
}
.chat-online {
  width: 7px;
  height: 7px;
  border-radius: 50%;
  background: #34d399;
  box-shadow: 0 0 0 0 rgba(52, 211, 153, .6);
  animation: chat-online 2s ease-out infinite;
}
.chat-feed { scrollbar-width: thin; scrollbar-color: rgba(255, 255, 255, .2) transparent; }
.chat-chip {
  background: rgba(255, 255, 255, .05);
  border: 1px solid rgba(255, 255, 255, .14);
  transition: background .2s, border-color .2s, transform .2s;
}
.chat-chip:hover { background: rgba(232, 25, 122, .15); border-color: rgba(232, 25, 122, .5); transform: translateY(-1px); }
.chat-user { background: linear-gradient(135deg, var(--gx-a), var(--gx-b) 60%, var(--gx-c)); }
.chat-input {
  background: rgba(255, 255, 255, .06);
  border: 1px solid rgba(255, 255, 255, .14);
  transition: border-color .2s, box-shadow .2s;
}
.chat-input:focus { outline: none; border-color: rgba(232, 25, 122, .7); box-shadow: 0 0 0 3px rgba(232, 25, 122, .25); }
.chat-typing-dot { background: linear-gradient(135deg, var(--gx-a), var(--gx-c)); }
.chat-pop-enter-active, .chat-pop-leave-active { transition: opacity .25s ease, transform .25s cubic-bezier(.2, .7, .2, 1); transform-origin: bottom right; }
.chat-pop-enter-from, .chat-pop-leave-to { opacity: 0; transform: translateY(12px) scale(.96); }
@keyframes chat-online {
  100% { box-shadow: 0 0 0 8px rgba(52, 211, 153, 0); }
}

.chat-typing {
  animation: chat-typing-enter 180ms ease-out both;
}
.chat-typing-dot {
  animation: chat-typing-bounce 1.25s ease-in-out infinite;
}
@keyframes chat-typing-enter {
  from { opacity: 0; transform: translateY(6px); }
  to { opacity: 1; transform: translateY(0); }
}
@keyframes chat-typing-bounce {
  0%, 60%, 100% { transform: translateY(0); opacity: 0.35; }
  30% { transform: translateY(-4px); opacity: 1; }
}
@media (prefers-reduced-motion: reduce) {
  .chat-typing, .chat-typing-dot, .chat-online { animation: none; }
  .chat-pop-enter-active, .chat-pop-leave-active { transition: none; }
  .chat-typing-dot { opacity: 0.6; }
}
</style>
