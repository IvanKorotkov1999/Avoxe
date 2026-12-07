/** Accordion: answers are in the HTML, the script only toggles them. */
export function initFaq(): void {
  document.querySelectorAll<HTMLElement>('[data-faq]').forEach((root) => {
    const items = Array.from(root.querySelectorAll<HTMLElement>('.faq__item'))

    const setOpen = (item: HTMLElement, open: boolean) => {
      item.classList.toggle('is-open', open)
      item.querySelector('.faq__question')?.setAttribute('aria-expanded', String(open))
    }

    items.forEach((item) => {
      item.querySelector('.faq__question')?.addEventListener('click', () => {
        const open = !item.classList.contains('is-open')
        items.forEach((other) => setOpen(other, false))
        setOpen(item, open)
      })
    })
  })
}
