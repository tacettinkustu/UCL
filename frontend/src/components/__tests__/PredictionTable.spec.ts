import { render } from '@testing-library/vue'
import PredictionTable from '../PredictionTable.vue'

describe('PredictionTable', () => {
  it('shows availability guidance before week four', () => {
    const { getByAltText, getByText } = render(PredictionTable, {
      props: {
        available: false,
        rows: [{ teamId: 1, teamName: 'Liverpool', percentage: 0 }],
      },
    })

    getByText('Available from week 4')
    getByText('Waiting for enough signal')
    getByAltText('Liverpool team logo')
  })
})
