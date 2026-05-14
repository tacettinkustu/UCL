<script setup lang="ts">
import TeamBadge from './TeamBadge.vue'
import type { StandingRow } from '../types/league'

defineProps<{
  rows: StandingRow[]
}>()
</script>

<template>
  <section class="panel">
    <div class="panel__header">
      <div>
        <p class="eyebrow">
          League Table
        </p>
        <h2>Standings</h2>
      </div>
      <span class="pill">Premier League rules</span>
    </div>

    <div class="table-wrap">
      <table class="league-table">
        <thead>
          <tr>
            <th>Team</th>
            <th>P</th>
            <th>W</th>
            <th>D</th>
            <th>L</th>
            <th>GF</th>
            <th>GA</th>
            <th>GD</th>
            <th>Pts</th>
          </tr>
        </thead>
        <tbody>
          <tr
            v-for="row in rows"
            :key="row.teamId"
          >
            <td>
              <TeamBadge
                :name="row.teamName"
                size="sm"
              />
            </td>
            <td>{{ row.played }}</td>
            <td>{{ row.wins }}</td>
            <td>{{ row.draws }}</td>
            <td>{{ row.losses }}</td>
            <td>{{ row.goalsFor }}</td>
            <td>{{ row.goalsAgainst }}</td>
            <td>{{ row.goalDifference }}</td>
            <td class="points">
              {{ row.points }}
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </section>
</template>
