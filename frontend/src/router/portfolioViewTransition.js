import { reactive } from 'vue'

/**
 * Shared-element morph between portfolio screenshots (View Transitions API):
 *   /portfolio            -> /portfolio/:key   card image grows into the detail preview
 *   /portfolio/:key       -> /portfolio        detail preview shrinks back into its card
 *   /portfolio/:key       -> /portfolio/:other related card grows into the new preview
 *
 * Screenshots opt in with `data-vt-key="<project key>"`. Only the two elements taking part get
 * a `view-transition-name`, and only for the duration of the transition. Browsers without
 * the API, reduced-motion users and every other route keep the normal fade from App.vue.
 */

export const viewTransitionState = reactive({ active: false })

const NAME = 'pf-shot'

const isPortfolioRoute = (route) => route.name === 'portfolio' || route.name === 'inspiration'

const morphKey = (to, from) => {
  if (!isPortfolioRoute(to) || !isPortfolioRoute(from) || to.path === from.path) {
    return null
  }
  return to.name === 'inspiration' ? to.params.key : from.params.key
}

const inViewport = (el) => {
  const rect = el.getBoundingClientRect()
  return rect.bottom > 0 && rect.top < window.innerHeight && rect.width > 0
}

const findShot = (key, { exclude = null, visibleOnly = false } = {}) => {
  const nodes = document.querySelectorAll(`[data-vt-key="${CSS.escape(String(key))}"]`)
  return [...nodes].find((el) => el !== exclude && el.isConnected && (!visibleOnly || inViewport(el))) || null
}

const waitForShot = (key, exclude, timeout = 900) =>
  new Promise((resolve) => {
    const started = performance.now()
    const tick = () => {
      const el = findShot(key, { exclude })
      if (el || performance.now() - started > timeout) {
        // one more macrotask so router scroll restoration has been applied
        setTimeout(() => resolve(el), 20)
        return
      }
      setTimeout(tick, 16)
    }
    tick()
  })

export function installPortfolioViewTransitions(router) {
  if (typeof document === 'undefined' || typeof document.startViewTransition !== 'function') {
    return
  }

  // beforeResolve: lazy route components are already loaded, so the swap is instant
  router.beforeResolve((to, from) => {
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
      return
    }
    const key = morphKey(to, from)
    const oldShot = key && findShot(key, { visibleOnly: true })
    if (!oldShot) {
      return
    }

    return new Promise((continueNavigation) => {
      let finishUpdate
      const updateDone = new Promise((resolve) => {
        finishUpdate = resolve
        // never keep the page frozen if the navigation is superseded without an afterEach
        setTimeout(resolve, 2000)
      })
      let newShot = null

      const stopListening = router.afterEach((_to, _from, failure) => {
        stopListening()
        if (failure) {
          finishUpdate()
          return
        }
        waitForShot(key, oldShot).then((el) => {
          newShot = el
          if (newShot) {
            newShot.style.viewTransitionName = NAME
          }
          finishUpdate()
        })
      })

      oldShot.style.viewTransitionName = NAME
      viewTransitionState.active = true

      const transition = document.startViewTransition(() => {
        // old state is captured; release the name before the new element claims it
        oldShot.style.viewTransitionName = ''
        continueNavigation()
        return updateDone
      })

      transition.finished.finally(() => {
        oldShot.style.viewTransitionName = ''
        if (newShot) {
          newShot.style.viewTransitionName = ''
        }
        viewTransitionState.active = false
      })
    })
  })
}
