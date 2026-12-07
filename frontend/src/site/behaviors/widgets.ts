/** Floating messenger button: opens a short list of messengers. */
export function initMessenger(): void {
  const root = document.querySelector<HTMLElement>('[data-messenger]')
  const toggle = root?.querySelector<HTMLButtonElement>('.messenger__toggle')
  if (!root || !toggle) return

  const setOpen = (open: boolean) => {
    root.classList.toggle('is-open', open)
    toggle.setAttribute('aria-expanded', String(open))
  }
  toggle.addEventListener('click', () => setOpen(!root.classList.contains('is-open')))
  document.addEventListener('click', (event) => {
    if (!root.contains(event.target as Node)) setOpen(false)
  })
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setOpen(false)
  })
}

const COOKIE_KEY = 'avoxe:cookie-accepted'

/** Cookie notice: shown until the visitor accepts it once. */
export function initCookieNotice(): void {
  const notice = document.querySelector<HTMLElement>('[data-cookie]')
  if (!notice) return
  try {
    if (localStorage.getItem(COOKIE_KEY)) return
  } catch {
    // Without storage the notice is simply shown on every visit.
  }
  notice.hidden = false
  const root = document.documentElement
  root.classList.add('has-cookie-notice')
  // The messenger button moves up by the real height of the notice.
  const measure = () => root.style.setProperty('--cookie-height', `${notice.offsetHeight}px`)
  measure()
  window.addEventListener('resize', measure)

  notice.querySelector('[data-cookie-accept]')?.addEventListener('click', () => {
    notice.hidden = true
    root.classList.remove('has-cookie-notice')
    window.removeEventListener('resize', measure)
    try {
      localStorage.setItem(COOKIE_KEY, '1')
    } catch {
      // Nothing to remember it in.
    }
  })
}
