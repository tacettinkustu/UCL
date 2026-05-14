<script setup lang="ts">
import { computed, onMounted } from 'vue'
import { storeToRefs } from 'pinia'
import { useRouter } from 'vue-router'
import TeamBadge from '../components/TeamBadge.vue'
import { useSimulationStore } from '../stores/simulation'

const router = useRouter()
const store = useSimulationStore()
const { season, isLoading, errorMessage } = storeToRefs(store)

const hasSeason = computed(() => season.value?.hasSeason ?? false)
const statusLabel = computed(() => {
  switch (season.value?.status) {
    case 'pending':
      return 'Fixtures generated'
    case 'in_progress':
      return 'Simulation in progress'
    case 'completed':
      return 'Season complete'
    default:
      return 'Ready to generate'
  }
})

const generateFixtures = async () => {
  await store.generateFixtures()
}

const goToSimulation = async () => {
  if (!season.value?.hasSeason) {
    return
  }

  await router.push('/simulation')
}

onMounted(async () => {
  if (!season.value) {
    await store.fetchSeason()
  }
})
</script>

<template>
  <main class="page-shell">
    <section class="hero">
      <div class="hero__copy">
        <p class="eyebrow">
          Insider One Showcase
        </p>
        <h1>Champions League simulator built for architecture, not just animation.</h1>
        <p class="hero__body">
          Generate a double round-robin fixture list, simulate the league week by week, surface title probabilities,
          and keep the standings truthful even after manual score edits.
        </p>
      </div>
      <div class="hero__status">
        <span class="pill">{{ statusLabel }}</span>
        <strong>{{ season?.teams.length ?? 0 }} teams</strong>
        <span>{{ season?.totalWeeks ?? 0 }} weeks</span>
      </div>
    </section>

    <p
      v-if="errorMessage"
      class="error-banner"
    >
      {{ errorMessage }}
    </p>

    <section class="content-grid">
      <article class="panel">
        <div class="panel__header">
          <div>
            <p class="eyebrow">
              Tournament Teams
            </p>
            <h2>Configured Power Profiles</h2>
          </div>
          <span class="pill">Seeded catalog</span>
        </div>

        <div class="team-list">
          <article
            v-for="team in season?.teams ?? []"
            :key="team.id"
            class="team-card"
          >
            <div class="team-card__body">
              <TeamBadge
                :name="team.name"
                :meta="`Power ${team.power}`"
                size="lg"
              />
            </div>
            <small class="team-card__stats">
              Attack {{ team.attackRating.toFixed(2) }} • Defence {{ team.defenseRating.toFixed(2) }} • Crowd
              {{ team.supporterStrength.toFixed(0) }}
            </small>
          </article>
        </div>

        <div class="button-row button-row--setup">
          <button
            class="button button--primary"
            type="button"
            :disabled="isLoading"
            @click="generateFixtures"
          >
            {{ hasSeason ? 'Regenerate Fixtures' : 'Generate Fixtures' }}
          </button>
          <button
            v-if="hasSeason"
            class="button button--ghost"
            type="button"
            @click="goToSimulation"
          >
            {{ season?.status === 'pending' ? 'Start Simulation' : 'Continue Simulation' }}
          </button>
        </div>
      </article>

      <article class="panel">
        <div class="panel__header">
          <div>
            <p class="eyebrow">
              Fixture Preview
            </p>
            <h2>Generated Schedule</h2>
          </div>
          <span class="pill">{{ hasSeason ? '6 matchweeks' : 'Waiting for generation' }}</span>
        </div>

        <div
          v-if="!hasSeason"
          class="empty-state"
        >
          <strong>No fixture set yet.</strong>
          <p>Create the schedule to reveal the league flow and unlock the simulator.</p>
        </div>

        <div
          v-else
          class="timeline-grid"
        >
          <article
            v-for="week in season?.fixtures"
            :key="week.weekNumber"
            class="timeline-card"
          >
            <h3>Week {{ week.weekNumber }}</h3>
            <div class="timeline-card__matches">
              <div
                v-for="fixture in week.matches"
                :key="fixture.id"
                class="timeline-card__match timeline-card__match--preview"
              >
                <div class="timeline-card__scoreline timeline-card__scoreline--preview">
                  <div class="fixture-card__team">
                    <TeamBadge
                      :name="fixture.homeTeam.name"
                      size="sm"
                    />
                  </div>
                  <span class="fixture-card__score fixture-card__score--muted">vs</span>
                  <div class="fixture-card__team fixture-card__team--away">
                    <TeamBadge
                      :name="fixture.awayTeam.name"
                      size="sm"
                    />
                  </div>
                </div>
              </div>
            </div>
          </article>
        </div>
      </article>
    </section>
  </main>
</template>
