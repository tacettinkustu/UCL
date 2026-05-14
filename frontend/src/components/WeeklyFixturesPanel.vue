<script setup lang="ts">
import TeamBadge from './TeamBadge.vue'
import type { FixtureMatch } from '../types/league'

defineProps<{
  weekNumber: number
  fixtures: FixtureMatch[]
  seasonCompleted: boolean
}>()

defineEmits<{
  edit: [fixture: FixtureMatch]
}>()
</script>

<template>
  <section class="panel">
    <div class="panel__header">
      <div>
        <p class="eyebrow">
          Matchday Focus
        </p>
        <h2>Week {{ weekNumber }}</h2>
      </div>
      <span class="pill">{{ seasonCompleted ? 'Final review' : 'Current round' }}</span>
    </div>

    <div class="fixture-list">
      <article
        v-for="fixture in fixtures"
        :key="fixture.id"
        class="fixture-card"
      >
        <div class="fixture-card__teams fixture-card__teams--focus">
          <div class="fixture-card__team">
            <TeamBadge
              :name="fixture.homeTeam.name"
              :logo-only="true"
              size="sm"
            />
          </div>
          <strong class="fixture-card__score">
            {{ fixture.result ? `${fixture.result.homeGoals} - ${fixture.result.awayGoals}` : 'VS' }}
          </strong>
          <div class="fixture-card__team fixture-card__team--away">
            <TeamBadge
              :name="fixture.awayTeam.name"
              :logo-only="true"
              size="sm"
            />
          </div>
        </div>

        <div class="fixture-card__meta">
          <span>{{ fixture.result?.source === 'manual' ? 'Edited result' : fixture.isPlayed ? 'Simulated' : 'Scheduled' }}</span>
          <button
            v-if="fixture.isEditable"
            class="button button--ghost"
            type="button"
            @click="$emit('edit', fixture)"
          >
            Edit Result
          </button>
        </div>
      </article>
    </div>
  </section>
</template>
