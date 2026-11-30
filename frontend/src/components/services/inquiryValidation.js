// Client-side checks for ServiceInquiryForm. Returns { field: errorKey } (keys of serviceInquiry.errors);
// the same rules are enforced again by StoreContactRequest on the server.
export const EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/
export const PHONE_PATTERN = /^\+?[\d\s()-]{7,20}$/

export function validateInquiry(form) {
  const errors = {}
  const name = (form.name || '').trim()
  const email = (form.email || '').trim()
  const phone = (form.phone || '').trim()
  const message = (form.message || '').trim()

  if (!name) {
    errors.name = 'nameRequired'
  }

  if (!email) {
    errors.email = 'emailRequired'
  } else if (!EMAIL_PATTERN.test(email)) {
    errors.email = 'emailInvalid'
  }

  if (phone && !PHONE_PATTERN.test(phone)) {
    errors.phone = 'phoneInvalid'
  }

  if (!message) {
    errors.message = 'messageRequired'
  } else if (message.length < 10) {
    errors.message = 'messageMin'
  }

  return errors
}

export const hasErrors = (errors) => Object.values(errors).some(Boolean)
