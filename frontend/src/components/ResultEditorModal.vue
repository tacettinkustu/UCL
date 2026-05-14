<script setup lang="ts">
import { computed, ref, watch } from 'vue'
import TeamBadge from './TeamBadge.vue'
import type { FixtureMatch, UpdateResultPayload } from '../types/league'

const props = defineProps<{
  open: boolean
  fixture: FixtureMatch | null
}>()

const emit = defineEmits<{
  close: []
  save: [payload: UpdateResultPayload]
}>()

const homeGoals = ref(0)
const awayGoals = ref(0)

watch(
  () => props.fixture,
  (fixture) => {
    homeGoals.value = fixture?.result?.homeGoals ?? 0
    awayGoals.value = fixture?.result?.awayGoals ?? 0
  },
  { immediate: true },
)

const isValid = computed(() => homeGoals.value >= 0 && awayGoals.value >= 0)

const submit = () => {
  if (!isValid.value) {
    return
  }

  emit('save', {
    homeGoals: homeGoals.value,
    awayGoals: awayGoals.value,
  })
}
</script>

<template>
  <div
    v-if="open && fixture"
    class="modal-backdrop"
    @click.self="$emit('close')"
  >
    <div class="modal-card">
      <div class="panel__header">
        <div>
          <p class="eyebrow">
            Manual Override
          </p>
          <h2>Edit Match Result</h2>
        </div>
        <button
          class="button button--ghost"
          type="button"
          @click="$emit('close')"
        >
          Close
        </button>
      </div>

      <div class="modal-card__fixture">
        <div class="fixture-card__team">
          <TeamBadge
            :name="fixture.homeTeam.name"
            size="sm"
          />
        </div>
        <strong class="fixture-card__score">VS</strong>
        <div class="fixture-card__team fixture-card__team--away">
          <TeamBadge
            :name="fixture.awayTeam.name"
            size="sm"
          />
        </div>
      </div>

      <div class="score-editor">
        <label>
          <span class="score-editor__label-header">
            <TeamBadge
              :name="fixture.homeTeam.name"
              size="sm"
            />
          </span>
          <input
            v-model.number="homeGoals"
            min="0"
            max="20"
            type="number"
          >
        </label>
        <label>
          <span class="score-editor__label-header">
            <TeamBadge
              :name="fixture.awayTeam.name"
              size="sm"
            />
          </span>
          <input
            v-model.number="awayGoals"
            min="0"
            max="20"
            type="number"
          >
        </label>
      </div>

      <p
        v-if="!isValid"
        class="error"
      >
        Goals must be zero or higher.
      </p>

      <div class="modal-card__actions">
        <button
          class="button button--ghost"
          type="button"
          @click="$emit('close')"
        >
          Cancel
        </button>
        <button
          class="button button--primary"
          type="button"
          :disabled="!isValid"
          @click="submit"
        >
          Save Result
        </button>
      </div>
    </div>
  </div>
</template>
