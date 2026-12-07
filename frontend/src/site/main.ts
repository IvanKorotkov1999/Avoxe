import '@fontsource-variable/montserrat/wght.css'
import './styles/main.scss'

import { initHeader } from './behaviors/header'
import { initFaq } from './behaviors/faq'
import { initReveal } from './behaviors/reveal'
import { initSliders } from './behaviors/slider'
import { initLightbox } from './behaviors/lightbox'
import { rememberSource } from './behaviors/source'
import { mountIslands } from './islands'

document.documentElement.classList.replace('no-js', 'js')

rememberSource()
initHeader()
initFaq()
initSliders()
initLightbox()
initReveal()
mountIslands()
