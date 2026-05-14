export const themeStorageKey = 'epl-mini-theme'
export const themeValues = ['light', 'dark'] as const

export type ThemePreference = (typeof themeValues)[number]

export const isThemePreference = (value: string | null): value is ThemePreference =>
  value === 'light' || value === 'dark'

export const getStoredTheme = (): ThemePreference | null => {
  if (typeof window === 'undefined') {
    return null
  }

  const storedTheme = window.localStorage.getItem(themeStorageKey)
  return isThemePreference(storedTheme) ? storedTheme : null
}

export const resolveTheme = (): ThemePreference => getStoredTheme() ?? 'dark'

export const applyTheme = (theme: ThemePreference) => {
  if (typeof document === 'undefined') {
    return
  }

  document.documentElement.dataset.theme = theme
  document.documentElement.style.colorScheme = theme
}

export const persistTheme = (theme: ThemePreference) => {
  if (typeof window === 'undefined') {
    return
  }

  window.localStorage.setItem(themeStorageKey, theme)
}

export const syncTheme = (theme: ThemePreference) => {
  applyTheme(theme)
  persistTheme(theme)
}
