import apps from '@/data/apps.json'

export function appList() {
  return Object.keys(apps).map((slug) => ({
    slug,
    ...apps[slug]
  }))
}

export function findApp(slug) {
  const app = apps[slug]
  if (!app) {
    return null
  }
  return { slug, ...app }
}
