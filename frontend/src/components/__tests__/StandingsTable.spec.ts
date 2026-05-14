import { render } from '@testing-library/vue'
import StandingsTable from '../StandingsTable.vue'

describe('StandingsTable', () => {
  it('renders rows and points', () => {
    const { getByAltText, getByText } = render(StandingsTable, {
      props: {
        rows: [
          {
            teamId: 1,
            teamName: 'Manchester City',
            played: 2,
            wins: 2,
            draws: 0,
            losses: 0,
            goalsFor: 4,
            goalsAgainst: 1,
            goalDifference: 3,
            points: 6,
          },
        ],
      },
    })

    getByText('Manchester City')
    getByAltText('Manchester City team logo')
    getByText('6')
  })
})
