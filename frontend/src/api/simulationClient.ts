import axios from 'axios'
import type { SeasonState, UpdateResultPayload } from '../types/league'

const api = axios.create({
  baseURL: import.meta.env.VITE_API_BASE_URL ?? 'http://localhost:8000/api',
  headers: {
    Accept: 'application/json',
  },
})

const unwrap = async (request: Promise<{ data: SeasonState }>): Promise<SeasonState> => {
  const response = await request

  return response.data
}

export const fetchSeason = async (): Promise<SeasonState> => unwrap(api.get('/season'))
export const generateFixtures = async (): Promise<SeasonState> => unwrap(api.post('/fixtures/generate'))
export const playNextWeek = async (): Promise<SeasonState> => unwrap(api.post('/simulation/play-next-week'))
export const playAll = async (): Promise<SeasonState> => unwrap(api.post('/simulation/play-all'))
export const resetSeason = async (): Promise<SeasonState> => unwrap(api.post('/reset'))
export const updateResult = async (
  fixtureId: number,
  payload: UpdateResultPayload,
): Promise<SeasonState> => unwrap(api.patch(`/results/${fixtureId}`, payload))
