import { applyTheme, getStoredTheme, resolveTheme, syncTheme, themeStorageKey } from '../theme'

describe('theme helpers', () => {
  beforeEach(() => {
    window.localStorage.clear()
    document.documentElement.removeAttribute('data-theme')
    document.documentElement.style.colorScheme = ''
  })

  it('returns only valid stored themes', () => {
    window.localStorage.setItem(themeStorageKey, 'dark')
    expect(getStoredTheme()).toBe('dark')

    window.localStorage.setItem(themeStorageKey, 'sepia')
    expect(getStoredTheme()).toBeNull()
  })

  it('defaults to dark when storage is empty', () => {
    expect(resolveTheme()).toBe('dark')
  })

  it('applies and persists the selected theme', () => {
    syncTheme('light')

    expect(document.documentElement.dataset.theme).toBe('light')
    expect(document.documentElement.style.colorScheme).toBe('light')
    expect(window.localStorage.getItem(themeStorageKey)).toBe('light')

    applyTheme('dark')
    expect(document.documentElement.dataset.theme).toBe('dark')
    expect(document.documentElement.style.colorScheme).toBe('dark')
  })
})
