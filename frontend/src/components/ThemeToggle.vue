<script setup lang="ts">
import type { ThemePreference } from '../lib/theme'

const theme = defineModel<ThemePreference>({ required: true })

const options: Array<{ label: string; value: ThemePreference }> = [
  { label: 'Light', value: 'light' },
  { label: 'Dark', value: 'dark' },
]
</script>

<template>
  <div
    class="theme-toggle"
    role="group"
    aria-label="Color theme"
  >
    <button
      v-for="option in options"
      :key="option.value"
      class="theme-toggle__option"
      :class="{ 'theme-toggle__option--active': theme === option.value }"
      :aria-pressed="theme === option.value"
      :aria-label="`Switch to ${option.label.toLowerCase()} theme`"
      type="button"
      @click="theme = option.value"
    >
      <span
        class="theme-toggle__icon"
        :class="`theme-toggle__icon--${option.value}`"
        aria-hidden="true"
      />
      <span>{{ option.label }}</span>
    </button>
  </div>
</template>
