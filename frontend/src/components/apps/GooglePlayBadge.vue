<template>
  <a :href="href" class="gp-badge" :aria-label="`Pobierz ${appName} z Google Play`" data-testid="google-play-badge">
    <img src="/img/google-play-badge-pl.png" alt="Pobierz z Google Play" width="646" height="250" loading="lazy" decoding="async" />
  </a>
</template>

<script setup>
/**
 * Official "Pobierz z Google Play" badge (Google Play badge guidelines: unmodified artwork,
 * links straight to the store listing), shown at the height of the neighbouring buttons.
 */
defineProps({
  href: { type: String, required: true },
  appName: { type: String, default: '' }
})
</script>

<style scoped>
.gp-badge {
  display: inline-flex;
  border-radius: 9px;
  transition: transform 0.25s ease, filter 0.25s ease;
}
.gp-badge img {
  display: block;
  width: auto;
  height: 52px;
}
.gp-badge:hover {
  transform: translateY(-2px);
  filter: drop-shadow(0 10px 22px rgba(232, 25, 122, 0.35));
}
.gp-badge:focus-visible {
  outline: 2px solid var(--gx-c, #7b5cff);
  outline-offset: 3px;
}
</style>
