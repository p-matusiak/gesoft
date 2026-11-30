/**
 * v-reveal — adds `is-in` once the element scrolls into view (styles: .rv in assets/service-fx.css).
 *   v-reveal            reveal with no delay
 *   v-reveal="120"      delay in ms (handy for staggering lists: v-reveal="index * 90")
 * Content is shown immediately when IntersectionObserver is missing or motion is reduced.
 */
let observer = null

const getObserver = () => {
  if (!observer) {
    observer = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-in')
          observer.unobserve(entry.target)
        }
      })
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 })
  }
  return observer
}

const canAnimate = () =>
  typeof window !== 'undefined' &&
  'IntersectionObserver' in window &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches

export const vReveal = {
  mounted(el, binding) {
    el.classList.add('rv')
    if (binding.value) {
      el.style.setProperty('--rv-d', `${binding.value}ms`)
    }
    if (!canAnimate()) {
      el.classList.add('is-in')
      return
    }
    getObserver().observe(el)
  },
  beforeUnmount(el) {
    observer?.unobserve(el)
  }
}
