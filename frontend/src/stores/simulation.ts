import axios from 'axios'
import { defineStore } from 'pinia'
import { computed, ref } from 'vue'
import * as simulationClient from '../api/simulationClient'
import type { FixtureMatch, FixtureWeek, SeasonState, UpdateResultPayload } from '../types/league'

const getErrorMessage = (error: unknown): string => {
  if (axios.isAxiosError(error)) {
    return error.response?.data?.message ?? error.message
  }

  if (error instanceof Error) {
    return error.message
  }

  return 'Something went wrong while updating the simulation.'
}

export const useSimulationStore = defineStore('simulation', () => {
  const season = ref<SeasonState | null>(null)
  const isLoading = ref(false)
  const errorMessage = ref<string | null>(null)

  const highlightedWeek = computed(() => {
    if (!season.value) {
      return 1
    }

    return season.value.seasonCompleted ? season.value.totalWeeks : season.value.currentWeek
  })

  const currentWeekCard = computed<FixtureWeek | undefined>(() =>
    season.value?.fixtures.find((week) => week.weekNumber === highlightedWeek.value),
  )

  const currentWeekFixtures = computed<FixtureMatch[]>(() => currentWeekCard.value?.matches ?? [])

  const latestResultsWeek = computed<FixtureWeek | undefined>(() =>
    season.value?.weekResults[season.value.weekResults.length - 1],
  )

  const execute = async (request: () => Promise<SeasonState>): Promise<SeasonState> => {
    isLoading.value = true
    errorMessage.value = null

    try {
      const nextSeason = await request()
      season.value = nextSeason

      return nextSeason
    } catch (error) {
      errorMessage.value = getErrorMessage(error)
      throw error
    } finally {
      isLoading.value = false
    }
  }

  return {
    season,
    isLoading,
    errorMessage,
    highlightedWeek,
    currentWeekCard,
    currentWeekFixtures,
    latestResultsWeek,
    fetchSeason: () => execute(simulationClient.fetchSeason),
    generateFixtures: () => execute(simulationClient.generateFixtures),
    playNextWeek: () => execute(simulationClient.playNextWeek),
    playAll: () => execute(simulationClient.playAll),
    resetSeason: () => execute(simulationClient.resetSeason),
    updateResult: (fixtureId: number, payload: UpdateResultPayload) =>
      execute(() => simulationClient.updateResult(fixtureId, payload)),
  }
})
