/**
 * Scroll-snap slider with a numeric pager.
 * Markup: [data-slider] > [data-slider-track] > items, plus an empty [data-slider-pager].
 */
export function initSliders(): void {
  document.querySelectorAll<HTMLElement>('[data-slider]').forEach((root) => {
    const track = root.querySelector<HTMLElement>('[data-slider-track]')
    const pager = root.querySelector<HTMLElement>('[data-slider-pager]')
    if (!track || !pager) return

    const arrow = (dir: 'prev' | 'next') =>
      `<svg viewBox="0 0 9 14" fill="none" aria-hidden="true"><path d="${
        dir === 'prev' ? 'M8 1 1.5 7 8 13' : 'M1 1l6.5 6L1 13'
      }" stroke="currentColor" stroke-width="1.2"/></svg>`

    let pages = 1

    const step = () => track.clientWidth + (parseFloat(getComputedStyle(track).columnGap) || 0)
    const current = () => Math.min(pages - 1, Math.round(track.scrollLeft / step()))
    const goTo = (page: number) => {
      const target = Math.max(0, Math.min(pages - 1, page))
      track.scrollTo({ left: target * step(), behavior: 'smooth' })
    }

    const render = () => {
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0
      pages = Math.max(1, Math.round((track.scrollWidth + gap) / (track.clientWidth + gap)))
      pager.hidden = pages < 2
      if (pages < 2) return

      const active = current()
      // Many pages (narrow screens) do not fit as buttons: show a compact counter instead.
      const numbers =
        pages > (window.innerWidth < 768 ? 4 : 8)
          ? `<span class="pager__count"><b>${active + 1}</b> / ${pages}</span>`
          : Array.from({ length: pages }, (_, i) =>
              `<button type="button" data-go="${i}" aria-label="Страница ${i + 1}"${
                i === active ? ' class="is-active" aria-current="true"' : ''
              }>${i + 1}</button>`,
            ).join('')
      pager.innerHTML =
        `<button type="button" data-go="prev" aria-label="Назад"${active === 0 ? ' disabled' : ''}>${arrow('prev')}</button>` +
        numbers +
        `<button type="button" data-go="next" aria-label="Вперёд"${active >= pages - 1 ? ' disabled' : ''}>${arrow('next')}</button>`
    }

    pager.addEventListener('click', (event) => {
      const button = (event.target as HTMLElement).closest<HTMLButtonElement>('[data-go]')
      if (!button) return
      const go = button.dataset.go
      goTo(go === 'prev' ? current() - 1 : go === 'next' ? current() + 1 : Number(go))
    })

    let frame = 0
    track.addEventListener('scroll', () => {
      cancelAnimationFrame(frame)
      frame = requestAnimationFrame(render)
    })
    new ResizeObserver(render).observe(track)
    render()
  })
}

/**
 * Row of photos shown two at a time: [data-pair-slider] with a scrollable [data-pair-track]
 * and a [data-pair-next] button that shows the next pair and returns to the start at the end.
 */
export function initPairSliders(): void {
  document.querySelectorAll<HTMLElement>('[data-pair-slider]').forEach((root) => {
    const track = root.querySelector<HTMLElement>('[data-pair-track]')
    const next = root.querySelector<HTMLElement>('[data-pair-next]')
    if (!track || !next) return

    next.addEventListener('click', () => {
      const gap = parseFloat(getComputedStyle(track).columnGap) || 0
      const atEnd = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4
      track.scrollTo({ left: atEnd ? 0 : track.scrollLeft + track.clientWidth + gap, behavior: 'smooth' })
    })
  })
}

/**
 * One photo at a time with arrows over it.
 * Markup: [data-photo-slider] with a scrolling [data-photo-track] and [data-photo-prev] / [data-photo-next].
 * The arrows wrap around at the ends.
 */
export function initPhotoSliders(): void {
  document.querySelectorAll<HTMLElement>('[data-photo-slider]').forEach((root) => {
    const track = root.querySelector<HTMLElement>('[data-photo-track]')
    if (!track) return

    const go = (dir: 1 | -1) => {
      const last = track.scrollWidth - track.clientWidth
      const target = track.scrollLeft + dir * track.clientWidth
      track.scrollTo({ left: target > last + 4 ? 0 : target < -4 ? last : target, behavior: 'smooth' })
    }
    root.querySelector('[data-photo-prev]')?.addEventListener('click', () => go(-1))
    root.querySelector('[data-photo-next]')?.addEventListener('click', () => go(1))
  })
}
