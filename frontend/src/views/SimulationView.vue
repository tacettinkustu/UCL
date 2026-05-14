<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, watch } from 'vue'
import { storeToRefs } from 'pinia'
import { useRouter } from 'vue-router'
import ChampionCelebration from '../components/ChampionCelebration.vue'
import PredictionTable from '../components/PredictionTable.vue'
import ResultEditorModal from '../components/ResultEditorModal.vue'
import SimulationControls from '../components/SimulationControls.vue'
import StandingsTable from '../components/StandingsTable.vue'
import WeekResultsTimeline from '../components/WeekResultsTimeline.vue'
import WeeklyFixturesPanel from '../components/WeeklyFixturesPanel.vue'
import { useSimulationStore } from '../stores/simulation'
import type { FixtureMatch, UpdateResultPayload } from '../types/league'

const router = useRouter()
const store = useSimulationStore()
const { season, isLoading, errorMessage, highlightedWeek, currentWeekFixtures } = storeToRefs(store)
const selectedFixture = ref<FixtureMatch | null>(null)
const showCelebration = ref(false)
const lastCelebratedSignature = ref<string | null>(null)
let celebrationTimer: ReturnType<typeof setTimeout> | null = null

const championName = computed(() => {
  if (!season.value?.seasonCompleted) {
    return ''
  }

  return season.value.standings[0]?.teamName ?? ''
})

const clearCelebrationTimer = () => {
  if (celebrationTimer) {
    clearTimeout(celebrationTimer)
    celebrationTimer = null
  }
}

const hideCelebration = () => {
  showCelebration.value = false
  clearCelebrationTimer()
}

const triggerCelebration = (signature: string) => {
  lastCelebratedSignature.value = signature
  showCelebration.value = true
  clearCelebrationTimer()
  celebrationTimer = setTimeout(() => {
    showCelebration.value = false
    celebrationTimer = null
  }, 4200)
}

const openEditor = (fixture: FixtureMatch) => {
  selectedFixture.value = fixture
}

const closeEditor = () => {
  selectedFixture.value = null
}

const saveResult = async (payload: UpdateResultPayload) => {
  if (!selectedFixture.value) {
    return
  }

  await store.updateResult(selectedFixture.value.id, payload)
  closeEditor()
}

const handleReset = async () => {
  hideCelebration()
  lastCelebratedSignature.value = null
  await store.resetSeason()
  await router.push('/')
}

watch(
  () => ({
    seasonId: season.value?.seasonId ?? null,
    completed: season.value?.seasonCompleted ?? false,
    champion: championName.value,
  }),
  ({ seasonId, completed, champion }) => {
    if (!seasonId || !completed || !champion) {
      hideCelebration()
      return
    }

    const signature = `${seasonId}:${champion}`

    if (lastCelebratedSignature.value === signature) {
      return
    }

    triggerCelebration(signature)
  },
  { immediate: true },
)

onMounted(async () => {
  if (!season.value) {
    await store.fetchSeason()
  }

  if (!store.season?.hasSeason) {
    await router.push('/')
  }
})

onBeforeUnmount(() => {
  clearCelebrationTimer()
})
</script>

<template>
  <main
    v-if="season"
    class="page-shell"
  >
    <ChampionCelebration
      :open="showCelebration"
      :champion-name="championName"
      @close="hideCelebration"
    />

    <section class="hero hero--compact">
      <div class="hero__copy">
        <p class="eyebrow">
          Simulation Mode
        </p>
        <h1>Drive the season forward, then audit every result without corrupting the table.</h1>
      </div>
      <div class="hero__status">
        <span class="pill">{{ season.status.replace('_', ' ') }}</span>
        <strong>Week {{ highlightedWeek }} / {{ season.totalWeeks }}</strong>
        <span>{{ season.seasonCompleted ? 'Final standings ready' : 'Next round armed' }}</span>
      </div>
    </section>

    <p
      v-if="errorMessage"
      class="error-banner"
    >
      {{ errorMessage }}
    </p>

    <section class="content-grid content-grid--three">
      <StandingsTable :rows="season.standings" />
      <WeeklyFixturesPanel
        :week-number="highlightedWeek"
        :fixtures="currentWeekFixtures"
        :season-completed="season.seasonCompleted"
        @edit="openEditor"
      />
      <PredictionTable
        :rows="season.predictions"
        :available="season.predictionAvailable"
      />
    </section>

    <SimulationControls
      :can-play-next-week="season.canPlayNextWeek"
      :can-play-all="season.canPlayAll"
      :season-completed="season.seasonCompleted"
      :is-loading="isLoading"
      @back="router.push('/')"
      @play-next-week="store.playNextWeek"
      @play-all="store.playAll"
      @reset="handleReset"
    />

    <WeekResultsTimeline
      :weeks="season.weekResults"
      @edit="openEditor"
    />

    <ResultEditorModal
      :open="selectedFixture !== null"
      :fixture="selectedFixture"
      @close="closeEditor"
      @save="saveResult"
    />
  </main>
</template>
