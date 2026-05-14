export interface TeamSummary {
  id: number
  name: string
  power: number
  attackRating: number
  defenseRating: number
  supporterStrength: number
}

export interface MatchResult {
  homeGoals: number
  awayGoals: number
  source: 'simulated' | 'manual'
}

export interface FixtureMatch {
  id: number
  weekNumber: number
  matchNumber: number
  homeTeam: Pick<TeamSummary, 'id' | 'name'>
  awayTeam: Pick<TeamSummary, 'id' | 'name'>
  result: MatchResult | null
  isPlayed: boolean
  playedAt: string | null
  isEditable: boolean
}

export interface FixtureWeek {
  weekNumber: number
  matches: FixtureMatch[]
}

export interface StandingRow {
  teamId: number
  teamName: string
  played: number
  wins: number
  draws: number
  losses: number
  goalsFor: number
  goalsAgainst: number
  goalDifference: number
  points: number
}

export interface PredictionRow {
  teamId: number
  teamName: string
  percentage: number
}

export interface SeasonState {
  hasSeason: boolean
  seasonId: number | null
  status: 'idle' | 'pending' | 'in_progress' | 'completed'
  currentWeek: number
  totalWeeks: number
  canPlayNextWeek: boolean
  canPlayAll: boolean
  seasonCompleted: boolean
  predictionAvailable: boolean
  teams: TeamSummary[]
  fixtures: FixtureWeek[]
  standings: StandingRow[]
  predictions: PredictionRow[]
  weekResults: FixtureWeek[]
}

export interface UpdateResultPayload {
  homeGoals: number
  awayGoals: number
}
