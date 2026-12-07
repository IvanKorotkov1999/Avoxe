<script setup lang="ts">
import { computed, reactive, ref } from 'vue'
import { readSource } from '../behaviors/source'

type FormType =
  | 'Callback'
  | 'Estimate'
  | 'Quote'
  | 'Service'
  | 'Product'
  | 'Partnership'
  | 'Showroom'
  | 'Feedback'

const props = withDefaults(
  defineProps<{
    formType?: FormType
    title?: string
    hint?: string
    submitText?: string
    directions?: string[]
    direction?: string
    serviceId?: number | null
    productId?: number | null
    allowFiles?: boolean
    policyUrl?: string
    csrfParam?: string
    csrfToken?: string
  }>(),
  {
    formType: 'Estimate',
    title: 'Отправить проект на предрасчёт',
    hint: 'Оставьте контакты и кратко опишите задачу.',
    submitText: 'Отправить заявку',
    directions: () => [],
    direction: '',
    serviceId: null,
    productId: null,
    allowFiles: true,
    policyUrl: '/privacy',
    csrfParam: '_csrf',
    csrfToken: '',
  },
)

const MAX_FILE_SIZE = 20 * 1024 * 1024
const FILE_TYPES = ['pdf', 'dwg', 'jpg', 'jpeg', 'png']

const fields = reactive({
  name: '',
  phone: '',
  email: '',
  direction: props.direction,
  message: '',
  consent: false,
  website: '', // honeypot
})
const files = ref<File[]>([])
const errors = reactive<Record<string, string>>({})
const status = ref<'idle' | 'sending' | 'sent'>('idle')
const failure = ref('')

const uid = Math.random().toString(36).slice(2, 8)
const id = (name: string) => `lead-${uid}-${name}`
const accept = computed(() => FILE_TYPES.map((ext) => `.${ext}`).join(','))

function formatPhone(event: Event) {
  const input = event.target as HTMLInputElement
  let digits = input.value.replace(/\D/g, '')
  if (!digits) {
    fields.phone = ''
    return
  }
  if (digits[0] === '8') digits = '7' + digits.slice(1)
  if (digits[0] !== '7') digits = '7' + digits
  digits = digits.slice(0, 11)

  let out = '+7'
  if (digits.length > 1) out += ' ' + digits.slice(1, 4)
  if (digits.length > 4) out += ' ' + digits.slice(4, 7)
  if (digits.length > 7) out += '-' + digits.slice(7, 9)
  if (digits.length > 9) out += '-' + digits.slice(9, 11)
  fields.phone = out
  input.value = out
}

function addFiles(event: Event) {
  const input = event.target as HTMLInputElement
  delete errors.files
  for (const file of Array.from(input.files ?? [])) {
    const ext = file.name.split('.').pop()?.toLowerCase() ?? ''
    if (!FILE_TYPES.includes(ext)) {
      errors.files = 'Допустимые форматы: PDF, DWG, JPG, PNG.'
    } else if (file.size > MAX_FILE_SIZE) {
      errors.files = 'Размер файла — до 20 МБ.'
    } else if (files.value.length < 5) {
      files.value.push(file)
    }
  }
  input.value = ''
}

function validate(): boolean {
  Object.keys(errors).forEach((key) => delete errors[key])

  if (fields.name.trim().length < 2) errors.name = 'Укажите, как к вам обращаться.'
  if (fields.phone.replace(/\D/g, '').length !== 11) errors.phone = 'Введите номер телефона полностью.'
  if (fields.email && !/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(fields.email)) {
    errors.email = 'Проверьте адрес электронной почты.'
  }
  if (!fields.consent) errors.consent = 'Нужно согласие на обработку персональных данных.'

  return Object.keys(errors).length === 0
}

async function submit() {
  if (status.value === 'sending' || !validate()) return
  status.value = 'sending'
  failure.value = ''

  const body = new FormData()
  body.append(props.csrfParam, props.csrfToken)
  body.append('FormType', props.formType)
  body.append('Name', fields.name.trim())
  body.append('Phone', fields.phone)
  body.append('Email', fields.email.trim())
  body.append('Direction', fields.direction)
  body.append('Message', fields.message.trim())
  body.append('IsConsentGiven', '1')
  body.append('Website', fields.website)
  body.append('PageUrl', location.href)
  body.append('PageTitle', document.title)
  if (props.serviceId) body.append('ServiceId', String(props.serviceId))
  if (props.productId) body.append('ProductId', String(props.productId))

  const source = readSource()
  body.append('UtmSource', source.utmSource ?? '')
  body.append('UtmMedium', source.utmMedium ?? '')
  body.append('UtmCampaign', source.utmCampaign ?? '')
  body.append('UtmTerm', source.utmTerm ?? '')
  body.append('UtmContent', source.utmContent ?? '')
  body.append('Referrer', source.referrer ?? '')
  files.value.forEach((file) => body.append('Files[]', file))

  try {
    const response = await fetch('/api/lead', {
      method: 'POST',
      body,
      headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
    })
    const data = await response.json().catch(() => ({}))

    if (response.ok && data.success) {
      status.value = 'sent'
      window.dispatchEvent(new CustomEvent('avoxe:lead', { detail: { formType: props.formType } }))
      return
    }
    if (response.status === 422 && data.errors) {
      Object.assign(errors, data.errors)
      failure.value = 'Проверьте заполнение полей.'
    } else {
      failure.value = data.message ?? 'Не удалось отправить заявку. Попробуйте ещё раз или позвоните нам.'
    }
  } catch {
    failure.value = 'Нет соединения с сервером. Проверьте интернет и попробуйте ещё раз.'
  }
  status.value = 'idle'
}
</script>

<template>
  <div v-if="status === 'sent'" class="form form__success" role="status">
    <h3>Заявка отправлена</h3>
    <p>Спасибо! Мы получили ваше обращение и свяжемся с вами в ближайшее время.</p>
  </div>

  <form v-else class="form" novalidate @submit.prevent="submit">
    <h3 class="form__title">{{ title }}</h3>
    <p v-if="hint" class="form__hint">{{ hint }}</p>

    <div class="form__grid">
      <label class="form__field" :class="{ 'has-error': errors.name }" :for="id('name')">
        <span class="form__label">Имя</span>
        <input
          :id="id('name')"
          v-model="fields.name"
          class="form__control"
          type="text"
          name="Name"
          autocomplete="name"
          placeholder="Как к вам обращаться"
          :aria-invalid="!!errors.name"
        />
        <span v-if="errors.name" class="form__error">{{ errors.name }}</span>
      </label>

      <label class="form__field" :class="{ 'has-error': errors.phone }" :for="id('phone')">
        <span class="form__label">Телефон</span>
        <input
          :id="id('phone')"
          :value="fields.phone"
          class="form__control"
          type="tel"
          name="Phone"
          inputmode="tel"
          autocomplete="tel"
          placeholder="+7 ___ ___-__-__"
          :aria-invalid="!!errors.phone"
          @input="formatPhone"
        />
        <span v-if="errors.phone" class="form__error">{{ errors.phone }}</span>
      </label>

      <label class="form__field form__field--full" :class="{ 'has-error': errors.email }" :for="id('email')">
        <span class="form__label">Email</span>
        <input
          :id="id('email')"
          v-model="fields.email"
          class="form__control"
          type="email"
          name="Email"
          autocomplete="email"
          placeholder="name@example.com"
          :aria-invalid="!!errors.email"
        />
        <span v-if="errors.email" class="form__error">{{ errors.email }}</span>
      </label>

      <label v-if="directions.length" class="form__field form__field--full" :for="id('direction')">
        <span class="form__label">Направление</span>
        <select :id="id('direction')" v-model="fields.direction" class="form__control" name="Direction">
          <option value="">Выберите направление</option>
          <option v-for="item in directions" :key="item" :value="item">{{ item }}</option>
        </select>
      </label>

      <label class="form__field form__field--full" :for="id('message')">
        <span class="form__label">О проекте</span>
        <textarea
          :id="id('message')"
          v-model="fields.message"
          class="form__control"
          name="Message"
          placeholder="Помещение, задача, сроки или вопросы"
        ></textarea>
      </label>

      <div v-if="allowFiles" class="form__field form__field--full">
        <label class="form__file">
          <input class="visually-hidden" type="file" multiple :accept="accept" @change="addFiles" />
          <u>Прикрепить файлы</u>
          <span>план, проект или фото помещения — PDF, DWG, JPG, PNG до 20 МБ</span>
        </label>
        <ul v-if="files.length" class="form__files">
          <li v-for="(file, index) in files" :key="file.name + index">
            {{ file.name }}
            <button type="button" aria-label="Убрать файл" @click="files.splice(index, 1)">×</button>
          </li>
        </ul>
        <span v-if="errors.files" class="form__error">{{ errors.files }}</span>
      </div>
    </div>

    <input v-model="fields.website" class="form__trap" type="text" name="Website" tabindex="-1" autocomplete="off" aria-hidden="true" />

    <label class="form__consent" :class="{ 'has-error': errors.consent }">
      <input v-model="fields.consent" type="checkbox" name="IsConsentGiven" />
      <span>
        Я даю согласие на обработку персональных данных в соответствии с
        <a :href="policyUrl" target="_blank" rel="noopener">политикой конфиденциальности</a>.
      </span>
    </label>
    <span v-if="errors.consent" class="form__error">{{ errors.consent }}</span>

    <button class="btn btn--solid form__submit" :class="{ 'is-loading': status === 'sending' }" type="submit">
      <span>{{ status === 'sending' ? 'Отправляем…' : submitText }}</span>
      <svg class="icon-arrow" viewBox="0 0 12 12" fill="none" aria-hidden="true">
        <path d="M1.5 10.5 10.5 1.5M3.5 1.5h7v7" stroke="currentColor" stroke-width="1.3" />
      </svg>
    </button>
    <p v-if="failure" class="form__status" role="alert">{{ failure }}</p>
  </form>
</template>
