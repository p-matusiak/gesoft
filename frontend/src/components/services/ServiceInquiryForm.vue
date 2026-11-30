<template>
  <div class="gx-card sif p-6 sm:p-9">
    <div v-if="sentTo" ref="successBox" class="text-center py-6" role="status" tabindex="-1" data-testid="inquiry-success">
      <span class="gx-tick sif-done mx-auto mb-5" aria-hidden="true">
        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path class="sif-draw" pathLength="1" d="M5 13l4 4L19 7" /></svg>
      </span>
      <h3 class="gx-h text-2xl font-bold mb-3">{{ $t('serviceInquiry.success.title') }}</h3>
      <p class="gx-muted mb-2">{{ $t('serviceInquiry.success.body') }}</p>
      <p class="font-medium break-all mb-7 text-white">{{ sentTo }}</p>
      <button type="button" class="gx-ghost" @click="sentTo = ''">{{ $t('serviceInquiry.success.again') }}</button>
    </div>

    <form v-else novalidate class="space-y-5" data-testid="inquiry-form" @submit.prevent="submit">
      <p v-if="showSummary" class="sif-alert" role="alert">{{ $t('serviceInquiry.errors.summary') }}</p>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div>
          <label :for="id('name')" class="sif-label">
            {{ $t('serviceInquiry.name') }} <span class="text-red-400" aria-hidden="true">{{ $t('serviceInquiry.required') }}</span>
          </label>
          <input
            :id="id('name')"
            v-model.trim="form.name"
            type="text"
            name="name"
            autocomplete="name"
            maxlength="120"
            required
            class="input-field"
            :class="{ 'border-red-500': errors.name }"
            :placeholder="$t('serviceInquiry.namePlaceholder')"
            :aria-invalid="!!errors.name"
            :aria-describedby="errors.name ? id('name-error') : undefined"
          />
          <p v-if="errors.name" :id="id('name-error')" class="sif-error">{{ errors.name }}</p>
        </div>

        <div>
          <label :for="id('email')" class="sif-label">
            {{ $t('serviceInquiry.email') }} <span class="text-red-400" aria-hidden="true">{{ $t('serviceInquiry.required') }}</span>
          </label>
          <input
            :id="id('email')"
            v-model.trim="form.email"
            type="email"
            name="email"
            autocomplete="email"
            maxlength="255"
            required
            class="input-field"
            :class="{ 'border-red-500': errors.email }"
            :placeholder="$t('serviceInquiry.emailPlaceholder')"
            :aria-invalid="!!errors.email"
            :aria-describedby="errors.email ? id('email-error') : undefined"
          />
          <p v-if="errors.email" :id="id('email-error')" class="sif-error">{{ errors.email }}</p>
        </div>

        <div>
          <label :for="id('phone')" class="sif-label">
            {{ $t('serviceInquiry.phone') }} <span class="gx-muted font-normal">{{ $t('serviceInquiry.optional') }}</span>
          </label>
          <input
            :id="id('phone')"
            v-model.trim="form.phone"
            type="tel"
            name="phone"
            autocomplete="tel"
            maxlength="50"
            class="input-field"
            :class="{ 'border-red-500': errors.phone }"
            :placeholder="$t('serviceInquiry.phonePlaceholder')"
            :aria-invalid="!!errors.phone"
            :aria-describedby="errors.phone ? id('phone-error') : undefined"
          />
          <p v-if="errors.phone" :id="id('phone-error')" class="sif-error">{{ errors.phone }}</p>
        </div>

        <div v-if="packages.length">
          <label :for="id('package')" class="sif-label">{{ $t('serviceInquiry.package') }}</label>
          <select :id="id('package')" v-model="form.package" name="package" class="input-field">
            <option v-for="item in packages" :key="item.id" :value="item.name">{{ item.name }} — {{ item.price }} {{ item.period }}</option>
            <option value="">{{ $t('serviceInquiry.packageNone') }}</option>
          </select>
        </div>
      </div>

      <fieldset v-if="channels.length">
        <legend class="sif-label">{{ $t('serviceInquiry.channels') }}</legend>
        <p class="gx-muted text-sm -mt-1 mb-3">{{ $t('serviceInquiry.channelsHint') }}</p>
        <div class="flex flex-wrap gap-2.5">
          <label v-for="channel in channels" :key="channel" class="sif-chip" :class="{ 'is-on': form.channels.includes(channel) }">
            <input v-model="form.channels" type="checkbox" name="channels[]" :value="channel" class="sr-only" />
            {{ channel }}
          </label>
        </div>
      </fieldset>

      <label class="flex items-start gap-3 text-sm text-[#c9cde0] cursor-pointer">
        <input v-model="form.ads" type="checkbox" name="ads" class="sif-check mt-0.5" />
        <span>{{ $t('serviceInquiry.ads') }}</span>
      </label>

      <div>
        <label :for="id('message')" class="sif-label">
          {{ $t('serviceInquiry.message') }} <span class="text-red-400" aria-hidden="true">{{ $t('serviceInquiry.required') }}</span>
        </label>
        <textarea
          :id="id('message')"
          v-model="form.message"
          name="message"
          rows="5"
          maxlength="4000"
          required
          class="input-field resize-y"
          :class="{ 'border-red-500': errors.message }"
          :placeholder="$t('serviceInquiry.messagePlaceholder')"
          :aria-invalid="!!errors.message"
          :aria-describedby="errors.message ? id('message-error') : undefined"
        ></textarea>
        <p v-if="errors.message" :id="id('message-error')" class="sif-error">{{ errors.message }}</p>
      </div>

      <p class="text-xs gx-muted leading-relaxed">
        {{ $t('serviceInquiry.privacy') }}
        <router-link to="/polityka-prywatnosci" class="underline hover:text-white">{{ $t('serviceInquiry.privacyLink') }}</router-link>.
      </p>

      <p v-if="serverError" class="sif-alert" role="alert">{{ serverError }}</p>

      <button type="submit" class="gx-btn w-full sm:w-auto" :disabled="submitting" :aria-busy="submitting">
        {{ submitting ? $t('serviceInquiry.submitting') : $t('serviceInquiry.submit') }}
      </button>
    </form>
  </div>
</template>

<script setup>
import { reactive, ref, nextTick } from 'vue'
import { useI18n } from 'vue-i18n'
import axios from 'axios'
import { validateInquiry, hasErrors } from './inquiryValidation'

/**
 * Quote request for a single service page. Posts to the same /api/contact endpoint as the
 * contact page (saved in contact_requests + e-mail/SMS to GESOFT), tagged with `source`.
 */
const props = defineProps({
  source: { type: String, required: true },
  packages: { type: Array, default: () => [] },
  channels: { type: Array, default: () => [] },
  defaultPackage: { type: String, default: '' }
})

const { t } = useI18n()

const blank = () => ({
  name: '',
  email: '',
  phone: '',
  package: props.defaultPackage,
  channels: [],
  ads: false,
  message: ''
})

const form = reactive(blank())
const errors = reactive({ name: '', email: '', phone: '', message: '' })
const submitting = ref(false)
const showSummary = ref(false)
const serverError = ref('')
const sentTo = ref('')
const successBox = ref(null)

const id = (field) => `${props.source}-${field}`

const setErrors = (next) => {
  Object.keys(errors).forEach((key) => { errors[key] = next[key] ? t(`serviceInquiry.errors.${next[key]}`) : '' })
}

const focusFirstError = () => {
  const first = ['name', 'email', 'phone', 'message'].find((key) => errors[key])
  if (first) {
    document.getElementById(id(first))?.focus()
  }
}

const choosePackage = (name) => {
  form.package = name
}

defineExpose({ choosePackage })

const submit = async () => {
  serverError.value = ''
  setErrors(validateInquiry(form))
  showSummary.value = hasErrors(errors)
  if (showSummary.value) {
    await nextTick()
    focusFirstError()
    return
  }

  submitting.value = true
  try {
    await axios.post('/api/contact', {
      source: props.source,
      name: form.name,
      email: form.email,
      phone: form.phone || null,
      package: form.package || null,
      channels: form.channels,
      ads: form.ads,
      message: form.message.trim()
    })
    sentTo.value = form.email
    Object.assign(form, blank())
    window.dataLayer?.push({ event: 'generate_lead', form_source: props.source })
    await nextTick()
    successBox.value?.focus()
  } catch (error) {
    const apiErrors = error.response?.data?.errors
    if (apiErrors) {
      Object.keys(errors).forEach((key) => { errors[key] = apiErrors[key]?.[0] || '' })
      showSummary.value = hasErrors(errors)
      if (!showSummary.value) {
        serverError.value = error.response?.data?.message || t('serviceInquiry.errors.server')
      }
      await nextTick()
      focusFirstError()
    } else {
      serverError.value = t('serviceInquiry.errors.server')
    }
  } finally {
    submitting.value = false
  }
}
</script>

<style scoped>
.sif-label {
  display: block;
  margin-bottom: 0.5rem;
  font-size: 0.875rem;
  font-weight: 600;
  color: #e4e6f2;
}
.sif-error {
  margin-top: 0.375rem;
  font-size: 0.875rem;
  color: #ff8a7f;
}
.sif-alert {
  padding: 0.75rem 1rem;
  border-radius: 0.75rem;
  border: 1px solid rgba(255, 61, 46, 0.45);
  background: rgba(255, 61, 46, 0.1);
  color: #ffb4ad;
  font-size: 0.9rem;
}
.sif-chip {
  position: relative;
  display: inline-flex;
  align-items: center;
  min-height: 44px;
  padding: 0 1.1rem;
  border-radius: 999px;
  border: 1px solid rgba(255, 255, 255, 0.16);
  color: #c9cde0;
  font-weight: 600;
  font-size: 0.9rem;
  cursor: pointer;
  transition: background 0.2s, border-color 0.2s, color 0.2s;
}
.sif-chip:hover { border-color: rgba(255, 255, 255, 0.35); color: #fff; }
.sif-chip:focus-within { outline: 2px solid var(--gx-c); outline-offset: 2px; }
.sif-chip.is-on {
  color: #fff;
  border-color: transparent;
  background: linear-gradient(90deg, var(--gx-a), var(--gx-b), var(--gx-c));
}
.sif-check {
  width: 1.1rem;
  height: 1.1rem;
  flex-shrink: 0;
  accent-color: var(--gx-b);
}
.sif-done {
  width: 3.25rem;
  height: 3.25rem;
  animation: sif-pop 0.6s cubic-bezier(0.3, 1.6, 0.5, 1) both;
  box-shadow: 0 0 0 0 rgba(232, 25, 122, 0.45);
}
.sif-draw {
  stroke-dasharray: 1;
  stroke-dashoffset: 1;
  animation: sif-draw 0.55s ease-out 0.35s forwards;
}
@keyframes sif-pop {
  from { scale: 0.3; opacity: 0; }
  70% { box-shadow: 0 0 0 14px rgba(232, 25, 122, 0); }
  to { scale: 1; opacity: 1; }
}
@keyframes sif-draw {
  to { stroke-dashoffset: 0; }
}
.input-field {
  transition: border-color 0.2s ease, box-shadow 0.3s ease;
}
.input-field:focus {
  box-shadow: 0 0 0 4px rgba(123, 92, 255, 0.18);
}
@media (prefers-reduced-motion: reduce) {
  .sif-draw { stroke-dashoffset: 0; }
}
</style>
