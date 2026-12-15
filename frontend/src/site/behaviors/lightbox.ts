/**
 * Full-screen viewer.
 * [data-lightbox="url"] opens one image; [data-gallery='["url", ...]'] opens a set that can be
 * paged through, starting from [data-gallery-index].
 */
export function initLightbox(): void {
  document.addEventListener('click', (event) => {
    const trigger = (event.target as HTMLElement).closest<HTMLElement>('[data-lightbox], [data-gallery]')
    if (!trigger) return

    let images: string[] = []
    if (trigger.dataset.gallery) {
      try {
        images = (JSON.parse(trigger.dataset.gallery) as unknown[]).filter((item): item is string => typeof item === 'string')
      } catch {
        images = []
      }
    } else if (trigger.dataset.lightbox) {
      images = [trigger.dataset.lightbox]
    }
    if (!images.length) return
    event.preventDefault()

    let index = Math.min(images.length - 1, Math.max(0, Number(trigger.dataset.galleryIndex) || 0))

    const overlay = document.createElement('div')
    overlay.className = 'lightbox'
    overlay.setAttribute('role', 'dialog')
    overlay.setAttribute('aria-modal', 'true')

    const image = document.createElement('img')
    image.alt = trigger.getAttribute('aria-label') ?? ''

    const button = (className: string, label: string, text: string) => {
      const element = document.createElement('button')
      element.className = className
      element.type = 'button'
      element.setAttribute('aria-label', label)
      element.textContent = text
      return element
    }
    const close = button('lightbox__close', 'Закрыть', '×')
    const count = document.createElement('span')
    count.className = 'lightbox__count'

    const show = (next: number) => {
      index = (next + images.length) % images.length
      image.src = images[index]
      count.textContent = `${index + 1} / ${images.length}`
    }
    const destroy = () => {
      overlay.remove()
      document.removeEventListener('keydown', onKey)
      trigger.focus()
    }
    const onKey = (e: KeyboardEvent) => {
      if (e.key === 'Escape') destroy()
      if (images.length > 1 && e.key === 'ArrowLeft') show(index - 1)
      if (images.length > 1 && e.key === 'ArrowRight') show(index + 1)
    }

    overlay.append(image, close)
    if (images.length > 1) {
      const prev = button('lightbox__nav lightbox__nav--prev', 'Предыдущее фото', '‹')
      const next = button('lightbox__nav lightbox__nav--next', 'Следующее фото', '›')
      prev.addEventListener('click', (e) => {
        e.stopPropagation()
        show(index - 1)
      })
      next.addEventListener('click', (e) => {
        e.stopPropagation()
        show(index + 1)
      })
      // On a set, a click on the photo itself shows the next one instead of closing.
      image.addEventListener('click', (e) => {
        e.stopPropagation()
        show(index + 1)
      })
      overlay.classList.add('lightbox--set')
      overlay.append(prev, next, count)
    }
    overlay.addEventListener('click', destroy)
    document.addEventListener('keydown', onKey)
    document.body.append(overlay)
    show(index)
    close.focus()
  })
}
