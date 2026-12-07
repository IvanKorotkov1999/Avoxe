/** Mobile menu toggle and touch-friendly dropdowns of the desktop navigation. */
export function initHeader(): void {
  const burger = document.querySelector<HTMLButtonElement>('[data-menu-toggle]')
  const menu = document.querySelector<HTMLElement>('[data-mobile-menu]')

  if (burger && menu) {
    const setOpen = (open: boolean) => {
      burger.setAttribute('aria-expanded', String(open))
      menu.classList.toggle('is-open', open)
      document.documentElement.classList.toggle('is-menu-open', open)
    }
    burger.addEventListener('click', () => setOpen(burger.getAttribute('aria-expanded') !== 'true'))
    menu.addEventListener('click', (event) => {
      if ((event.target as HTMLElement).closest('a')) setOpen(false)
    })
    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') setOpen(false)
    })
    window.matchMedia('(min-width: 1280px)').addEventListener('change', () => setOpen(false))

    menu.querySelectorAll<HTMLButtonElement>('[data-submenu-toggle]').forEach((toggle) => {
      toggle.addEventListener('click', () => {
        const open = toggle.getAttribute('aria-expanded') !== 'true'
        toggle.setAttribute('aria-expanded', String(open))
        const panel = toggle.nextElementSibling as HTMLElement | null
        if (panel) panel.hidden = !open
      })
    })
  }

  // On touch screens the first tap on a parent item opens its dropdown.
  const items = document.querySelectorAll<HTMLElement>('.nav__item--parent')
  items.forEach((item) => {
    const link = item.querySelector<HTMLAnchorElement>('.nav__link')
    link?.addEventListener('click', (event) => {
      if (!window.matchMedia('(hover: none)').matches || item.classList.contains('is-open')) return
      event.preventDefault()
      items.forEach((other) => other.classList.remove('is-open'))
      item.classList.add('is-open')
    })
  })
  document.addEventListener('click', (event) => {
    if (!(event.target as HTMLElement).closest('.nav__item--parent')) {
      items.forEach((item) => item.classList.remove('is-open'))
    }
  })
}
