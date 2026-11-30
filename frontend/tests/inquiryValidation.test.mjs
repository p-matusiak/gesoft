import test from 'node:test'
import assert from 'node:assert/strict'
import { validateInquiry, hasErrors } from '../src/components/services/inquiryValidation.js'

const valid = {
  name: 'Anna Nowak',
  email: 'anna@example.com',
  phone: '+48 600 100 200',
  message: 'Chcemy prowadzić Facebooka i Instagrama.'
}

test('accepts a complete enquiry', () => {
  assert.deepEqual(validateInquiry(valid), {})
  assert.equal(hasErrors({ name: '', email: '' }), false)
})

test('phone is optional', () => {
  assert.deepEqual(validateInquiry({ ...valid, phone: '' }), {})
})

test('requires name, email and message', () => {
  assert.deepEqual(validateInquiry({ name: ' ', email: '', phone: '', message: '' }), {
    name: 'nameRequired',
    email: 'emailRequired',
    message: 'messageRequired'
  })
})

test('rejects malformed email addresses', () => {
  for (const email of ['anna', 'anna@', 'anna@example', 'anna @example.com', 'anna@example.c']) {
    assert.equal(validateInquiry({ ...valid, email }).email, 'emailInvalid', email)
  }
})

test('rejects phone numbers with letters or too few digits', () => {
  assert.equal(validateInquiry({ ...valid, phone: 'zadzwoń wieczorem' }).phone, 'phoneInvalid')
  assert.equal(validateInquiry({ ...valid, phone: '12 34' }).phone, 'phoneInvalid')
  assert.equal(validateInquiry({ ...valid, phone: '(33) 812-34-56' }).phone, undefined)
})

test('message needs at least 10 characters after trimming', () => {
  assert.equal(validateInquiry({ ...valid, message: '   krótko   ' }).message, 'messageMin')
})

test('hasErrors detects any message', () => {
  assert.equal(hasErrors({ name: '', email: 'x' }), true)
})
