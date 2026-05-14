import { fireEvent, render } from '@testing-library/vue'
import SimulationControls from '../SimulationControls.vue'

describe('SimulationControls', () => {
  it('emits actions when enabled buttons are clicked', async () => {
    const { getByText, emitted } = render(SimulationControls, {
      props: {
        canPlayNextWeek: true,
        canPlayAll: true,
        seasonCompleted: false,
        isLoading: false,
      },
    })

    await fireEvent.click(getByText('Play Next Week'))
    await fireEvent.click(getByText('Play All Weeks'))
    await fireEvent.click(getByText('Reset Data'))

    expect(emitted()['playNextWeek']).toHaveLength(1)
    expect(emitted()['playAll']).toHaveLength(1)
    expect(emitted()['reset']).toHaveLength(1)
  })
})
