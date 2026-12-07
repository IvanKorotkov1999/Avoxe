/**
 * Remembers where the visitor came from (first touch within the browser session)
 * so that every lead can be attributed to an ad channel, search engine or referrer.
 */
const KEY = 'avoxe:source'

export interface LeadSource {
  utmSource: string
  utmMedium: string
  utmCampaign: string
  utmTerm: string
  utmContent: string
  referrer: string
  landing: string
}

export function rememberSource(): void {
  try {
    if (sessionStorage.getItem(KEY)) return
    const params = new URLSearchParams(location.search)
    const external = document.referrer && new URL(document.referrer).host !== location.host
    const source: LeadSource = {
      utmSource: params.get('utm_source') ?? '',
      utmMedium: params.get('utm_medium') ?? '',
      utmCampaign: params.get('utm_campaign') ?? '',
      utmTerm: params.get('utm_term') ?? '',
      utmContent: params.get('utm_content') ?? '',
      referrer: external ? document.referrer : '',
      landing: location.pathname + location.search,
    }
    sessionStorage.setItem(KEY, JSON.stringify(source))
  } catch {
    // Storage can be unavailable (private mode); the lead is then saved as a direct visit.
  }
}

export function readSource(): Partial<LeadSource> {
  try {
    return JSON.parse(sessionStorage.getItem(KEY) ?? '{}')
  } catch {
    return {}
  }
}
