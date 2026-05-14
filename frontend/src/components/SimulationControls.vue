<script setup lang="ts">
defineProps<{
  canPlayNextWeek: boolean
  canPlayAll: boolean
  seasonCompleted: boolean
  isLoading: boolean
}>()

defineEmits<{
  back: []
  playNextWeek: []
  playAll: []
  reset: []
}>()
</script>

<template>
  <section class="panel panel--controls">
    <div class="panel__header">
      <div>
        <p class="eyebrow">
          Command Center
        </p>
        <h2>Simulation Controls</h2>
      </div>
      <span class="pill">{{ seasonCompleted ? 'Season complete' : 'Season in motion' }}</span>
    </div>

    <div class="control-grid">
      <button
        class="button button--ghost"
        type="button"
        @click="$emit('back')"
      >
        Back to Fixtures
      </button>
      <button
        class="button button--primary"
        type="button"
        :disabled="isLoading || !canPlayNextWeek"
        @click="$emit('playNextWeek')"
      >
        Play Next Week
      </button>
      <button
        class="button button--primary"
        type="button"
        :disabled="isLoading || !canPlayAll"
        @click="$emit('playAll')"
      >
        Play All Weeks
      </button>
      <button
        class="button button--danger"
        type="button"
        :disabled="isLoading"
        @click="$emit('reset')"
      >
        Reset Data
      </button>
    </div>
  </section>
</template>
