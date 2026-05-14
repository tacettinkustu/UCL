<script setup lang="ts">
import { ref, watch } from 'vue'
import { RouterView } from 'vue-router'
import ThemeToggle from './components/ThemeToggle.vue'
import { resolveTheme, syncTheme, type ThemePreference } from './lib/theme'

const theme = ref<ThemePreference>(resolveTheme())

watch(
  theme,
  (value) => {
    syncTheme(value)
  },
  { immediate: true },
)
</script>

<template>
  <ThemeToggle v-model="theme" />
  <RouterView />
</template>
