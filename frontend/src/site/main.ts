import '@fontsource-variable/montserrat/wght.css'
import './styles/main.scss'

import { initHeader } from './behaviors/header'
import { initFaq } from './behaviors/faq'
import { initReveal } from './behaviors/reveal'
import { initPairSliders, initPhotoSliders, initSliders } from './behaviors/slider'
import { initLightbox } from './behaviors/lightbox'
import { rememberSource } from './behaviors/source'
import { initAnalytics } from './behaviors/analytics'
import { initCookieNotice, initMessenger } from './behaviors/widgets'
import { mountIslands } from './islands'

document.documentElement.classList.replace('no-js', 'js')

rememberSource()
initHeader()
initFaq()
initSliders()
initPairSliders()
initPhotoSliders()
initLightbox()
initReveal()
mountIslands()
initMessenger()
initCookieNotice()
initAnalytics()
