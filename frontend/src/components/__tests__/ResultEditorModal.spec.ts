import { fireEvent, render } from '@testing-library/vue'
import ResultEditorModal from '../ResultEditorModal.vue'

describe('ResultEditorModal', () => {
  it('emits the edited score payload', async () => {
    const { getAllByAltText, getAllByDisplayValue, getByText, emitted } = render(ResultEditorModal, {
      props: {
        open: true,
        fixture: {
          id: 11,
          weekNumber: 2,
          matchNumber: 1,
          homeTeam: { id: 1, name: 'Arsenal' },
          awayTeam: { id: 2, name: 'Chelsea' },
          result: { homeGoals: 1, awayGoals: 1, source: 'simulated' as const },
          isPlayed: true,
          playedAt: null,
          isEditable: true,
        },
      },
    })

    expect(getAllByAltText('Arsenal team logo').length).toBeGreaterThan(0)
    expect(getAllByAltText('Chelsea team logo').length).toBeGreaterThan(0)

    await fireEvent.update(getAllByDisplayValue('1')[0], '3')
    await fireEvent.click(getByText('Save Result'))

    expect(emitted()['save']?.[0]).toEqual([{ homeGoals: 3, awayGoals: 1 }])
  })
})
