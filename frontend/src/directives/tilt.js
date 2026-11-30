/**
 * v-tilt: 3D tilt that follows the cursor, plus pointer-tracked CSS variables for the
 * spotlight / border glow / image parallax styled in assets/portfolio-fx.css.
 *
 * Transform and transition are written inline so they win over the theme's card hover
 * (`translateY(-6px)` in theme-dark.css); the lift is kept inside the inline transform.
 * Touch devices and prefers-reduced-motion get no tilt at all.
 *
 * Usage: v-tilt or v-tilt="{ max: 6, lift: 4, perspective: 1200 }"
 */

const canTilt = () =>
  typeof window !== 'undefined' &&
  window.matchMedia('(hover: hover) and (pointer: fine)').matches &&
  !window.matchMedia('(prefers-reduced-motion: reduce)').matches

const RELEASE = 'transform 0.7s cubic-bezier(0.2, 0.8, 0.2, 1)'
const FOLLOW = 'transform 0.14s ease-out'

export const vTilt = {
  mounted(el, binding) {
    if (!canTilt()) {
      return
    }

    const options = binding.value || {}
    const max = options.max ?? 9
    const lift = options.lift ?? 6
    const perspective = options.perspective ?? 1000

    let rect = null
    let frame = 0

    el.classList.add('fx-tilt')

    const apply = (px, py) => {
      el.style.setProperty('--mx', `${(px * 100).toFixed(1)}%`)
      el.style.setProperty('--my', `${(py * 100).toFixed(1)}%`)
      el.style.setProperty('--px', (px - 0.5).toFixed(3))
      el.style.setProperty('--py', (py - 0.5).toFixed(3))
      const rx = ((0.5 - py) * max).toFixed(2)
      const ry = ((px - 0.5) * max).toFixed(2)
      el.style.transform = `perspective(${perspective}px) translateY(-${lift}px) rotateX(${rx}deg) rotateY(${ry}deg)`
    }

    const onEnter = () => {
      rect = el.getBoundingClientRect()
      el.classList.add('is-tilting')
      el.style.transition = FOLLOW
    }

    const onMove = (event) => {
      if (!rect) {
        onEnter()
      }
      const px = Math.min(Math.max((event.clientX - rect.left) / rect.width, 0), 1)
      const py = Math.min(Math.max((event.clientY - rect.top) / rect.height, 0), 1)
      cancelAnimationFrame(frame)
      frame = requestAnimationFrame(() => apply(px, py))
    }

    const onLeave = () => {
      cancelAnimationFrame(frame)
      rect = null
      el.classList.remove('is-tilting')
      el.style.transition = RELEASE
      el.style.transform = ''
    }

    el.addEventListener('pointerenter', onEnter)
    el.addEventListener('pointermove', onMove)
    el.addEventListener('pointerleave', onLeave)

    el._fxTiltCleanup = () => {
      cancelAnimationFrame(frame)
      el.removeEventListener('pointerenter', onEnter)
      el.removeEventListener('pointermove', onMove)
      el.removeEventListener('pointerleave', onLeave)
    }
  },

  unmounted(el) {
    el._fxTiltCleanup?.()
    delete el._fxTiltCleanup
  }
}
