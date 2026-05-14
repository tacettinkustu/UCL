<script setup lang="ts">
import { computed } from 'vue'
import { getTeamBrand } from '../lib/teamBrand'

const props = withDefaults(
  defineProps<{
    name: string
    meta?: string
    logoOnly?: boolean
    size?: 'sm' | 'md' | 'lg'
  }>(),
  {
    meta: '',
    logoOnly: false,
    size: 'md',
  },
)

const brand = computed(() => getTeamBrand(props.name))
</script>

<template>
  <div
    class="team-badge"
    :class="[`team-badge--${props.size}`, { 'team-badge--logo-only': props.logoOnly }]"
    :style="{
      '--team-accent': brand.accent,
      '--team-glow': brand.glow,
      '--team-logo-scale': String(brand.scale ?? 0.92),
      '--team-logo-offset-y': brand.offsetY ?? '0px',
    }"
  >
    <span class="team-badge__logo-shell">
      <img
        class="team-badge__logo"
        :src="brand.logo"
        :alt="`${props.name} team logo`"
      >
    </span>
    <span
      v-if="!props.logoOnly"
      class="team-badge__copy"
    >
      <strong>{{ props.name }}</strong>
      <small v-if="props.meta">{{ props.meta }}</small>
    </span>
  </div>
</template>
