<template>
  <div>
    <header class="pt-20 sm:pt-24 pb-10 sm:pb-14 border-b border-gray-200 bg-white">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Ścieżka strony" class="text-sm text-gray-500 mb-7 flex items-center gap-2">
          <router-link to="/technologie" class="hover:text-brand-600">Technologie</router-link><span aria-hidden="true">/</span><span>{{ guide.label || 'Laravel' }}</span>
        </nav>
        <p class="text-sm font-semibold text-brand-600 mb-4">{{ guide.eyebrow || 'WIEDZA TECHNICZNA · LARAVEL' }}</p>
        <h1 class="heading-1 mb-5">{{ guide.title }}</h1>
        <p class="text-lg sm:text-xl text-gray-600 leading-relaxed">{{ guide.lead }}</p>
        <div class="flex flex-wrap gap-x-7 gap-y-2 text-sm text-gray-500 mt-7">
          <span>Tekst przygotował GESOFT</span><time :datetime="guide.updated">Aktualizacja: {{ guide.updatedLabel }}</time><span>{{ guide.version }}</span><span>Około {{ guide.readingMinutes }} min czytania</span>
        </div>
      </div>
    </header>

    <article class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
      <figure class="mb-12">
        <img :src="guide.photos[0].src" :alt="guide.photos[0].alt" width="1600" height="1067" fetchpriority="high" class="w-full h-64 sm:h-80 lg:h-96 object-cover rounded-lg" />
        <figcaption class="text-xs sm:text-sm text-gray-500 mt-3 leading-relaxed">{{ guide.photos[0].caption }} Fot. <a :href="guide.photos[0].source" target="_blank" rel="noopener noreferrer" class="underline">{{ guide.photos[0].author }} / Unsplash</a>.</figcaption>
      </figure>
      <div class="border-l-4 border-brand-600 bg-gray-50 px-5 py-5 mb-10 text-gray-700 leading-relaxed">
        <p>{{ guide.articleNote || 'Wyjaśniamy możliwości narzędzi na przykładach pracy firmy. Wartości na wykresach przyjęliśmy na potrzeby opisanych przykładów.' }}</p>
      </div>
      <details open class="bg-gray-50 border border-gray-200 rounded-lg p-5 sm:p-7 mb-14">
        <summary class="font-semibold text-lg cursor-pointer">Spis treści ({{ guide.sections.length }})</summary>
        <ol class="mt-5 grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-x-7 gap-y-3 text-sm list-decimal list-inside">
          <li v-for="section in guide.sections" :key="section.id"><a :href="`#${section.id}`" class="text-gray-600 hover:text-brand-600">{{ section.title }}</a></li>
        </ol>
      </details>

      <template v-for="(section, index) in guide.sections" :key="section.id">
        <section :id="section.id" class="scroll-mt-24 mb-12 sm:mb-16">
          <div class="flex items-baseline gap-3 mb-5"><span aria-hidden="true" class="text-sm font-semibold text-brand-600">{{ String(index + 1).padStart(2, '0') }}</span><h2 class="text-2xl sm:text-3xl font-bold">{{ section.title }}</h2></div>
          <p v-for="(paragraph, p) in section.paragraphs" :key="p" class="text-base sm:text-lg text-gray-700 leading-relaxed mb-5">{{ paragraph }}</p>
          <div v-if="section.table" class="overflow-x-auto my-7 rounded-lg border border-gray-200">
            <table class="w-full min-w-[600px] text-sm text-left">
              <caption class="text-left font-semibold p-4">{{ section.table.caption }}</caption>
              <thead class="bg-gray-50"><tr><th v-for="heading in section.table.headers" :key="heading" class="p-4 border-y border-gray-200">{{ heading }}</th></tr></thead>
              <tbody><tr v-for="(row, r) in section.table.rows" :key="r" class="border-b border-gray-100"><td v-for="(cell, c) in row" :key="c" class="p-4 align-top leading-relaxed">{{ cell }}</td></tr></tbody>
            </table>
          </div>
          <details v-if="section.code" class="my-7 rounded-lg border border-gray-200 p-4">
            <summary class="text-sm font-semibold cursor-pointer">{{ section.code.title }} · przykład kodu</summary>
            <figure class="mt-4">
            <pre class="overflow-x-auto rounded-lg bg-gray-900 text-gray-100 p-5 text-sm leading-relaxed"><code>{{ section.code.text }}</code></pre>
            <figcaption class="text-sm text-gray-500 mt-3 leading-relaxed">{{ section.code.note }}</figcaption>
            </figure>
          </details>
          <p v-if="section.sources.length" class="text-sm text-gray-500 mt-5">Więcej w dokumentacji: <template v-for="(source, sourceIndex) in section.sources" :key="source.url"><span v-if="sourceIndex"> · </span><a :href="source.url" target="_blank" rel="noopener noreferrer" class="text-brand-700 underline underline-offset-2">{{ source.title }}</a></template>.</p>
          <figure v-if="section.visual" class="my-9 border border-gray-200 rounded-lg p-4 sm:p-7 bg-gray-50">
            <h3 class="text-lg font-semibold mb-5">{{ guide.visuals[section.visual].title }}</h3>
            <img :src="guide.visuals[section.visual].src" :alt="guide.visuals[section.visual].alt" width="1200" height="600" loading="lazy" class="w-full h-auto bg-white rounded" />
            <a :href="guide.visuals[section.visual].src" target="_blank" rel="noopener noreferrer" class="inline-block mt-3 text-sm text-brand-700 underline">Otwórz grafikę w pełnej wielkości</a>
            <figcaption class="text-sm text-gray-600 mt-4 leading-relaxed">{{ guide.visuals[section.visual].caption }}</figcaption>
            <div v-if="guide.visuals[section.visual].table" class="overflow-x-auto mt-5">
              <table class="w-full text-sm text-left">
                <caption class="text-left font-semibold mb-2">{{ guide.visuals[section.visual].table.caption }}</caption>
                <thead><tr class="border-b border-gray-300"><th v-for="heading in guide.visuals[section.visual].table.headers" :key="heading" class="py-2 pr-3">{{ heading }}</th></tr></thead>
                <tbody><tr v-for="(row, r) in guide.visuals[section.visual].table.rows" :key="r" class="border-b border-gray-200"><td v-for="(cell, c) in row" :key="c" class="py-2 pr-3">{{ cell }}</td></tr></tbody>
              </table>
            </div>
            <table v-if="section.visual === 'queries'" class="mt-5 w-full text-sm border-collapse text-left">
              <caption class="text-left font-semibold mb-2">Przykładowa liczba odczytów z bazy</caption>
              <thead><tr class="border-b border-gray-300"><th class="py-2 pr-2">Zamówienia</th><th class="py-2 pr-2">Klient pobierany osobno</th><th class="py-2">Wspólne pobranie</th></tr></thead>
              <tbody><tr v-for="n in [10, 50, 100]" :key="n" class="border-b border-gray-200"><td class="py-2">{{ n }}</td><td>{{ n + 1 }}</td><td>2</td></tr></tbody>
            </table>
            <table v-if="section.visual === 'queue'" class="mt-5 w-full text-sm border-collapse text-left">
              <caption class="text-left font-semibold mb-2">Czasy przyjęte w przykładzie</caption>
              <thead><tr class="border-b border-gray-300"><th class="py-2 pr-2">Wariant</th><th class="py-2 pr-2">Obsługa polecenia</th><th class="py-2">Praca w tle</th></tr></thead>
              <tbody><tr class="border-b border-gray-200"><td class="py-2">Cała praca przed odpowiedzią</td><td>2200 ms</td><td>0 ms</td></tr><tr><td class="py-2">Część pracy w tle</td><td>200 ms</td><td>2000 ms</td></tr></tbody>
            </table>
          </figure>
        </section>
        <figure v-if="section.id === 'wdrozenie'" class="mb-16">
          <img :src="guide.photos[1].src" :alt="guide.photos[1].alt" width="1600" height="1067" loading="lazy" class="w-full h-64 sm:h-80 lg:h-96 object-cover rounded-lg" />
          <figcaption class="mt-3 text-sm text-gray-500">{{ guide.photos[1].caption }} Fot. <a :href="guide.photos[1].source" target="_blank" rel="noopener noreferrer" class="underline">{{ guide.photos[1].author }} / Unsplash</a>.</figcaption>
        </figure>
      </template>

      <aside class="border border-gray-200 rounded-lg bg-gray-50 p-6 sm:p-8 mb-12">
        <h2 class="text-xl font-bold mb-4">Porozmawiajmy o Twojej aplikacji</h2>
        <p class="text-gray-700 leading-relaxed mb-5">{{ guide.ctaText || 'Opowiedz, jak pracuje Twoja firma i co chcesz ułatwić. Wspólnie omówimy potrzebne funkcje aplikacji.' }}</p>
        <div class="flex flex-wrap gap-3"><router-link to="/uslugi/laravel-vue" class="btn-primary">{{ guide.ctaLabel || 'Aplikacje w Laravel i Vue.js' }}</router-link><router-link to="/kontakt" class="btn-secondary">Porozmawiajmy o projekcie</router-link></div>
      </aside>
      <section id="zrodla" class="scroll-mt-24 border-t border-gray-200 pt-8">
        <h2 class="text-2xl font-bold mb-5">Źródła i informacje o tekście</h2>
        <p class="text-gray-600 leading-relaxed mb-5">{{ guide.methodology || 'Tekst powstał na podstawie oficjalnej dokumentacji. Przykłady przygotowaliśmy, aby pokazać zastosowanie narzędzi w pracy firmy.' }}</p>
        <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-3 text-sm"><li v-for="source in sources" :key="source.url"><a :href="source.url" target="_blank" rel="noopener noreferrer" class="text-brand-700 underline underline-offset-2">{{ source.title }}</a></li></ul>
        <p class="text-sm text-gray-500 mt-7">Zdjęcia: Christopher Gower i Annie Spratt / Unsplash. <a href="https://unsplash.com/license" target="_blank" rel="noopener noreferrer" class="underline">Licencja Unsplash</a>. Wykresy i schemat przygotował GESOFT.</p>
      </section>
    </article>
  </div>
</template>

<script setup>
import { computed } from 'vue'
const props = defineProps({ guide: { type: Object, required: true } })
const sources = computed(() => [...new Map(props.guide.sections.flatMap(section => section.sources).map(source => [source.url, source])).values()])
</script>
