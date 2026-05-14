import { render } from '@testing-library/vue'
import TeamBadge from '../TeamBadge.vue'

describe('TeamBadge', () => {
  it('renders a known team logo and meta copy', () => {
    const { getByAltText, getByText } = render(TeamBadge, {
      props: {
        name: 'Liverpool',
        meta: 'Power 92',
        size: 'lg' as const,
      },
    })

    getByAltText('Liverpool team logo')
    getByText('Power 92')
  })

  it('can render logo only without the team name label', () => {
    const { getByAltText, queryByText } = render(TeamBadge, {
      props: {
        name: 'Arsenal',
        logoOnly: true,
        size: 'sm' as const,
      },
    })

    getByAltText('Arsenal team logo')
    expect(queryByText('Arsenal')).toBeNull()
  })
})
