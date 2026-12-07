import { createApp, defineAsyncComponent, type Component } from 'vue'

// Interactive widgets mounted into server-rendered pages:
// <div data-island="lead-form" data-props='{"formType":"Estimate"}'></div>
const registry: Record<string, Component> = {
  'lead-form': defineAsyncComponent(() => import('./LeadForm.vue')),
}

export function mountIslands(): void {
  document.querySelectorAll<HTMLElement>('[data-island]').forEach((el) => {
    const component = registry[el.dataset.island ?? '']
    if (!component) return

    let props: Record<string, unknown> = {}
    try {
      props = JSON.parse(el.dataset.props ?? '{}')
    } catch {
      console.warn('Invalid island props', el)
    }
    el.innerHTML = ''
    createApp(component, props).mount(el)
  })
}
