<script setup lang="ts">
import TeamBadge from './TeamBadge.vue'
import type { FixtureMatch, FixtureWeek } from '../types/league'

defineProps<{
  weeks: FixtureWeek[]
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
          Timeline
        </p>
        <h2>Week Results</h2>
      </div>
      <span class="pill">Editable history</span>
    </div>

    <div class="timeline-grid">
      <article
        v-for="week in weeks"
        :key="week.weekNumber"
        class="timeline-card"
      >
        <h3>Week {{ week.weekNumber }}</h3>
        <div class="timeline-card__matches">
          <div
            v-for="fixture in week.matches"
            :key="fixture.id"
            class="timeline-card__match"
          >
            <div class="timeline-card__match-main">
              <div class="timeline-card__scoreline">
                <div class="fixture-card__team">
                  <TeamBadge
                    :name="fixture.homeTeam.name"
                    size="sm"
                  />
                </div>
                <strong class="fixture-card__score">
                  {{ fixture.result?.homeGoals }} - {{ fixture.result?.awayGoals }}
                </strong>
                <div class="fixture-card__team fixture-card__team--away">
                  <TeamBadge
                    :name="fixture.awayTeam.name"
                    size="sm"
                  />
                </div>
              </div>
              <span>{{ fixture.result?.source === 'manual' ? 'Edited result' : 'Simulated result' }}</span>
            </div>
            <button
              class="button button--ghost"
              type="button"
              @click="$emit('edit', fixture)"
            >
              Edit
            </button>
          </div>
        </div>
      </article>
    </div>
  </section>
</template>
