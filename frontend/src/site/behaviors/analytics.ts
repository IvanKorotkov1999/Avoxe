/**
 * Yandex Metrika and Google Analytics. Counter ids come from the site settings
 * (rendered into #analytics-config); without them nothing is loaded.
 */
interface Config {
  metrika?: string
  ga?: string
}

declare global {
  interface Window {
    ym?: (...args: unknown[]) => void
    dataLayer?: unknown[]
    gtag?: (...args: unknown[]) => void
  }
}

let config: Config = {}

function loadScript(src: string): void {
  const script = document.createElement('script')
  script.async = true
  script.src = src
  document.head.appendChild(script)
}

/** Sends a goal to every connected counter. */
export function reachGoal(goal: string): void {
  if (config.metrika && window.ym) window.ym(Number(config.metrika), 'reachGoal', goal)
  if (config.ga && window.gtag) window.gtag('event', goal)
}

export function initAnalytics(): void {
  const node = document.getElementById('analytics-config')
  if (node) {
    try {
      config = JSON.parse(node.textContent ?? '{}')
    } catch {
      config = {}
    }
  }

  if (config.metrika) {
    const queue: unknown[][] = []
    const ym = (...args: unknown[]) => queue.push(args)
    ;(ym as unknown as { a: unknown[][]; l: number }).a = queue
    ;(ym as unknown as { l: number }).l = Date.now()
    window.ym = window.ym ?? ym
    loadScript('https://mc.yandex.ru/metrika/tag.js')
    window.ym(Number(config.metrika), 'init', { clickmap: true, trackLinks: true, accurateTrackBounce: true, webvisor: true })
  }
  if (config.ga) {
    window.dataLayer = window.dataLayer ?? []
    window.gtag = (...args: unknown[]) => window.dataLayer!.push(args)
    window.gtag('js', new Date())
    window.gtag('config', config.ga)
    loadScript(`https://www.googletagmanager.com/gtag/js?id=${config.ga}`)
  }

  // Goals: a sent form and a click on any element marked with data-goal.
  window.addEventListener('avoxe:lead', (event) => {
    const type = (event as CustomEvent<{ formType?: string }>).detail?.formType ?? 'form'
    reachGoal('lead')
    reachGoal(`lead_${type.toLowerCase()}`)
  })
  document.addEventListener('click', (event) => {
    const target = (event.target as Element).closest<HTMLElement>('[data-goal]')
    if (target?.dataset.goal) reachGoal(target.dataset.goal)
  })
}
