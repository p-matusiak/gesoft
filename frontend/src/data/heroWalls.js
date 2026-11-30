import { projectsData } from '@/data/projects'
import apps from '@/data/apps.json'
import techLogos from '@/data/techLogos.json'

/**
 * Image / logo sets for the animated wall behind subpage banners (ScreenshotWall.vue).
 * Every page gets its own mix so the banners don't look copy-pasted.
 * Thumbnails are light WebP copies generated from the originals:
 *   /portfolio/x.png                          -> /portfolio/thumbs/x.webp          (480px)
 *   /aplikacje/<slug>/google-play/screen-N.png -> /aplikacje/thumbs/<slug>-screen-N.webp (300px)
 * Technologies use logo tiles from data/techLogos.json (Simple Icons, CC0).
 */

const thumb = (project) => project.image.replace('/portfolio/', '/portfolio/thumbs/').replace(/\.png$/, '.webp')

// Round-robin over categories so neighbouring tiles differ (dashboard, shop, phone, ...)
const interleave = (projects) => {
  const groups = {}
  projects.forEach((p) => { (groups[p.category] ||= []).push(p) })
  const queues = Object.values(groups)
  const out = []
  while (queues.some((q) => q.length)) {
    queues.forEach((q) => { if (q.length) out.push(q.shift()) })
  }
  return out
}

const take = (projects, count, offset = 0) => {
  const list = [...projects.slice(offset), ...projects.slice(0, offset)]
  return list.slice(0, count).map(thumb)
}

const appScreens = () =>
  Object.entries(apps).flatMap(([slug, app]) =>
    (app.screenshots || [])
      .filter((s) => !s.landscape)
      .map((s) => `/aplikacje/thumbs/${slug}-${s.src.split('/').pop().replace(/\.png$/, '.webp')}`)
  )

const mixed = interleave(projectsData)

export const heroWalls = {
  portfolio: () => ({ images: take(projectsData, 20) }),
  services: () => ({ images: take(mixed, 20) }),
  about: () => ({ images: take(mixed, 20, 20) }),
  contact: () => ({ images: take(mixed, 20, 40) }),
  technologies: () => ({ logos: techLogos.logos }),
  articles: () => ({ images: take(mixed, 24, 10), variant: 'center' }),
  apps: () => ({ images: appScreens(), variant: 'center', portrait: true })
}

export const resolveHeroWall = (name) => (name && heroWalls[name] ? heroWalls[name]() : null)
