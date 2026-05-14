import { createPinia, setActivePinia } from 'pinia'
import * as simulationClient from '../../api/simulationClient'
import { useSimulationStore } from '../simulation'
import type { SeasonState } from '../../types/league'

vi.mock('../../api/simulationClient', () => ({
  fetchSeason: vi.fn(),
  generateFixtures: vi.fn(),
  playNextWeek: vi.fn(),
  playAll: vi.fn(),
  resetSeason: vi.fn(),
  updateResult: vi.fn(),
}))

const makeSeason = (overrides: Partial<SeasonState>): SeasonState => ({
  hasSeason: false,
  seasonId: null,
  status: 'idle',
  currentWeek: 1,
  totalWeeks: 6,
  canPlayNextWeek: false,
  canPlayAll: false,
  seasonCompleted: false,
  predictionAvailable: false,
  teams: [{ id: 1, name: 'Manchester City', power: 94, attackRating: 0.93, defenseRating: 0.89, supporterStrength: 85 }],
  fixtures: [],
  standings: [],
  predictions: [],
  weekResults: [],
  ...overrides,
})

describe('simulation store', () => {
  it('handles the full smoke flow through mocked api responses', async () => {
    setActivePinia(createPinia())
    const store = useSimulationStore()

    vi.mocked(simulationClient.fetchSeason).mockResolvedValueOnce(makeSeason({}))
    vi.mocked(simulationClient.generateFixtures).mockResolvedValueOnce(
      makeSeason({
        hasSeason: true,
        seasonId: 1,
        status: 'pending',
        canPlayNextWeek: true,
        canPlayAll: true,
        fixtures: [{ weekNumber: 1, matches: [] }],
      }),
    )
    vi.mocked(simulationClient.playNextWeek).mockResolvedValueOnce(
      makeSeason({
        hasSeason: true,
        seasonId: 1,
        status: 'in_progress',
        currentWeek: 2,
        canPlayNextWeek: true,
        canPlayAll: true,
        weekResults: [
          {
            weekNumber: 1,
            matches: [
              {
                id: 7,
                weekNumber: 1,
                matchNumber: 1,
                homeTeam: { id: 1, name: 'Manchester City' },
                awayTeam: { id: 2, name: 'Arsenal' },
                result: { homeGoals: 1, awayGoals: 0, source: 'simulated' },
                isPlayed: true,
                playedAt: null,
                isEditable: true,
              },
            ],
          },
        ],
      }),
    )
    vi.mocked(simulationClient.updateResult).mockResolvedValueOnce(
      makeSeason({
        hasSeason: true,
        seasonId: 1,
        status: 'in_progress',
        currentWeek: 2,
        canPlayNextWeek: true,
        canPlayAll: true,
        weekResults: [
          {
            weekNumber: 1,
            matches: [
              {
                id: 7,
                weekNumber: 1,
                matchNumber: 1,
                homeTeam: { id: 1, name: 'Manchester City' },
                awayTeam: { id: 2, name: 'Arsenal' },
                result: { homeGoals: 3, awayGoals: 1, source: 'manual' },
                isPlayed: true,
                playedAt: null,
                isEditable: true,
              },
            ],
          },
        ],
      }),
    )
    vi.mocked(simulationClient.resetSeason).mockResolvedValueOnce(makeSeason({}))

    await store.fetchSeason()
    expect(store.season?.hasSeason).toBe(false)

    await store.generateFixtures()
    expect(store.season?.hasSeason).toBe(true)

    await store.playNextWeek()
    expect(store.season?.currentWeek).toBe(2)

    await store.updateResult(7, { homeGoals: 3, awayGoals: 1 })
    expect(store.season?.weekResults[0]?.matches[0]?.result?.source).toBe('manual')

    await store.resetSeason()
    expect(store.season?.hasSeason).toBe(false)
  })
})
