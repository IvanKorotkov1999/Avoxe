/** Opens the full image for any element with [data-lightbox="url"]. */
export function initLightbox(): void {
  document.addEventListener('click', (event) => {
    const trigger = (event.target as HTMLElement).closest<HTMLElement>('[data-lightbox]')
    const src = trigger?.dataset.lightbox
    if (!trigger || !src) return
    event.preventDefault()

    const overlay = document.createElement('div')
    overlay.className = 'lightbox'
    overlay.setAttribute('role', 'dialog')
    overlay.setAttribute('aria-modal', 'true')

    const image = document.createElement('img')
    image.src = src
    image.alt = trigger.getAttribute('aria-label') ?? ''

    const close = document.createElement('button')
    close.className = 'lightbox__close'
    close.type = 'button'
    close.setAttribute('aria-label', 'Закрыть')
    close.textContent = '×'

    const destroy = () => {
      overlay.remove()
      document.removeEventListener('keydown', onKey)
      trigger.focus()
    }
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') destroy()
    }

    overlay.append(image, close)
    overlay.addEventListener('click', destroy)
    document.addEventListener('keydown', onKey)
    document.body.append(overlay)
    close.focus()
  })
}
