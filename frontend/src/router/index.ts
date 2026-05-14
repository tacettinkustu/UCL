import { createRouter, createWebHistory } from 'vue-router'
import SetupView from '../views/SetupView.vue'
import SimulationView from '../views/SimulationView.vue'

export default createRouter({
  history: createWebHistory(),
  routes: [
    {
      path: '/',
      name: 'setup',
      component: SetupView,
    },
    {
      path: '/simulation',
      name: 'simulation',
      component: SimulationView,
    },
  ],
})
