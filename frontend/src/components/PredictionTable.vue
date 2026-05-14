<script setup lang="ts">
import TeamBadge from './TeamBadge.vue'
import type { PredictionRow } from '../types/league'

defineProps<{
  rows: PredictionRow[]
  available: boolean
}>()
</script>

<template>
  <section class="panel">
    <div class="panel__header">
      <div>
        <p class="eyebrow">
          Monte Carlo
        </p>
        <h2>Championship Predictions</h2>
      </div>
      <span :class="['pill', { 'prediction-pill--live': available }]">
        {{ available ? 'Live now' : 'Available from week 4' }}
      </span>
    </div>

    <p
      v-if="!available"
      class="hint"
    >
      Predictions unlock once the tournament enters the final three weeks.
    </p>

    <div class="prediction-list">
      <article
        v-for="row in rows"
        :key="row.teamId"
        class="prediction-item"
      >
        <TeamBadge
          :name="row.teamName"
          :meta="available ? 'Based on remaining fixtures' : 'Waiting for enough signal'"
          size="sm"
        />
        <strong>{{ row.percentage.toFixed(1) }}%</strong>
      </article>
    </div>
  </section>
</template>
