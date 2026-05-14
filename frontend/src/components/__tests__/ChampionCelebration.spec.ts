import { fireEvent, render } from '@testing-library/vue'
import ChampionCelebration from '../ChampionCelebration.vue'

describe('ChampionCelebration', () => {
  it('renders champion copy and badge when open', () => {
    const { getByAltText, getByText } = render(ChampionCelebration, {
      props: {
        open: true,
        championName: 'Liverpool',
      },
    })

    getByText('Season Complete')
    getByText('Liverpool Are Champions')
    getByAltText('Liverpool team logo')
  })

  it('stays hidden when closed', () => {
    const { queryByText } = render(ChampionCelebration, {
      props: {
        open: false,
        championName: 'Arsenal',
      },
    })

    expect(queryByText('Arsenal Are Champions')).toBeNull()
  })

  it('emits close when the x button is pressed', async () => {
    const { getByLabelText, emitted } = render(ChampionCelebration, {
      props: {
        open: true,
        championName: 'Chelsea',
      },
    })

    await fireEvent.click(getByLabelText('Close celebration'))

    expect(emitted().close).toHaveLength(1)
  })
})
