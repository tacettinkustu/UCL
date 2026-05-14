<script setup lang="ts">
import { computed } from 'vue'
import { getTeamBrand } from '../lib/teamBrand'
import TeamBadge from './TeamBadge.vue'

const props = defineProps<{
  open: boolean
  championName: string
}>()

defineEmits<{
  close: []
}>()

const brand = computed(() => getTeamBrand(props.championName))

const sparks = [
  { x: '-40%', y: '-138%', rotate: '-16deg', delay: '0ms', color: '#f6d66d' },
  { x: '-18%', y: '-152%', rotate: '8deg', delay: '110ms', color: '#52d0bb' },
  { x: '10%', y: '-144%', rotate: '-6deg', delay: '160ms', color: '#ff8e6e' },
  { x: '34%', y: '-132%', rotate: '18deg', delay: '60ms', color: '#8fd8ff' },
  { x: '-46%', y: '-102%', rotate: '24deg', delay: '220ms', color: '#ffffff' },
  { x: '42%', y: '-108%', rotate: '-24deg', delay: '240ms', color: '#f6d66d' },
  { x: '-24%', y: '-92%', rotate: '-22deg', delay: '300ms', color: '#52d0bb' },
  { x: '18%', y: '-88%', rotate: '14deg', delay: '280ms', color: '#ff8e6e' },
] as const
</script>

<template>
  <Transition name="champion-pop">
    <aside
      v-if="open && championName"
      class="champion-celebration"
      aria-live="polite"
      aria-atomic="true"
    >
      <div class="champion-celebration__veil" />
      <div
        class="champion-celebration__card"
        :style="{
          '--champion-accent': brand.accent,
          '--champion-glow': brand.glow,
        }"
      >
        <button
          class="champion-celebration__close"
          type="button"
          aria-label="Close celebration"
          @click="$emit('close')"
        >
          <svg
            class="champion-celebration__close-icon"
            viewBox="0 0 16 16"
            aria-hidden="true"
          >
            <path
              d="M3.5 3.5L12.5 12.5M12.5 3.5L3.5 12.5"
              fill="none"
              stroke="currentColor"
              stroke-linecap="round"
              stroke-width="2"
            />
          </svg>
        </button>

        <div class="champion-celebration__sparks">
          <span
            v-for="spark in sparks"
            :key="`${spark.x}-${spark.y}-${spark.delay}`"
            class="champion-celebration__spark"
            :style="{
              '--spark-x': spark.x,
              '--spark-y': spark.y,
              '--spark-rotate': spark.rotate,
              '--spark-delay': spark.delay,
              '--spark-color': spark.color,
            }"
          />
        </div>

        <p class="eyebrow">
          Season Complete
        </p>
        <h2>{{ championName }} Are Champions</h2>
        <p class="champion-celebration__body">
          The final whistle has gone. The table is locked and the title belongs to {{ championName }}.
        </p>

        <div class="champion-celebration__badge">
          <TeamBadge
            :name="championName"
            meta="Crowned after six matchweeks"
            size="lg"
          />
        </div>
      </div>
    </aside>
  </Transition>
</template>

<style scoped>
.champion-celebration {
  position: fixed;
  inset: 0;
  z-index: 30;
  display: grid;
  place-items: center;
  padding: 24px;
  pointer-events: none;
}

.champion-celebration__veil {
  position: absolute;
  inset: 0;
  background:
    radial-gradient(circle at top, rgba(255, 255, 255, 0.09), transparent 30%),
    rgba(8, 11, 15, 0.42);
  backdrop-filter: blur(4px);
}

.champion-celebration__card {
  position: relative;
  width: min(560px, calc(100vw - 32px));
  padding: 28px 28px 24px;
  pointer-events: auto;
  border-radius: 28px;
  border: 1px solid rgba(255, 255, 255, 0.14);
  background:
    radial-gradient(circle at top center, var(--champion-glow), transparent 42%),
    linear-gradient(165deg, rgba(9, 13, 18, 0.98), rgba(19, 24, 31, 0.96));
  box-shadow:
    0 36px 90px rgba(0, 0, 0, 0.34),
    inset 0 1px 0 rgba(255, 255, 255, 0.08);
  text-align: center;
  overflow: hidden;
}

.champion-celebration__close {
  position: absolute;
  top: 14px;
  right: 14px;
  z-index: 2;
  width: 38px;
  height: 38px;
  display: grid;
  place-items: center;
  border: 0;
  border-radius: 999px;
  background: rgba(255, 255, 255, 0.08);
  color: #f7f3eb;
  padding: 0;
  cursor: pointer;
  transition: transform 180ms ease, background 180ms ease, opacity 180ms ease;
}

.champion-celebration__close-icon {
  width: 14px;
  height: 14px;
  display: block;
}

.champion-celebration__close:hover {
  transform: scale(1.05);
  background: rgba(255, 255, 255, 0.14);
}

.champion-celebration__card::after {
  content: '';
  position: absolute;
  inset: auto -12% -38% -12%;
  height: 52%;
  background: radial-gradient(circle, var(--champion-glow), transparent 64%);
  filter: blur(18px);
}

.champion-celebration__card h2 {
  position: relative;
  z-index: 1;
  margin: 0 0 10px;
  font-family: 'Space Grotesk', 'Avenir Next', sans-serif;
  font-size: clamp(2rem, 4vw, 3rem);
  line-height: 0.95;
}

.champion-celebration__body {
  position: relative;
  z-index: 1;
  margin: 0 auto 22px;
  max-width: 34ch;
  color: rgba(247, 243, 235, 0.8);
}

.champion-celebration__badge {
  position: relative;
  z-index: 1;
  width: fit-content;
  margin: 0 auto;
  padding: 16px 18px;
  border-radius: 22px;
  background: rgba(255, 255, 255, 0.04);
  border: 1px solid rgba(255, 255, 255, 0.08);
}

.champion-celebration__sparks {
  position: absolute;
  inset: 50% 50% auto auto;
}

.champion-celebration__spark {
  position: absolute;
  left: 0;
  top: 0;
  width: 12px;
  height: 38px;
  border-radius: 999px;
  background: linear-gradient(180deg, #ffffff, var(--spark-color));
  opacity: 0;
  transform: translate(0, 0) rotate(0deg) scale(0.4);
  animation: spark-burst 1.1s ease-out forwards;
  animation-delay: var(--spark-delay);
  box-shadow: 0 0 18px color-mix(in srgb, var(--spark-color) 70%, white 30%);
}

.champion-pop-enter-active,
.champion-pop-leave-active {
  transition: opacity 260ms ease;
}

.champion-pop-enter-from,
.champion-pop-leave-to {
  opacity: 0;
}

.champion-pop-enter-active .champion-celebration__card {
  animation: champion-card-in 420ms cubic-bezier(0.18, 0.89, 0.32, 1.24);
}

@keyframes champion-card-in {
  0% {
    opacity: 0;
    transform: translateY(22px) scale(0.92);
  }

  100% {
    opacity: 1;
    transform: translateY(0) scale(1);
  }
}

@keyframes spark-burst {
  0% {
    opacity: 0;
    transform: translate(0, 0) rotate(0deg) scale(0.3);
  }

  18% {
    opacity: 1;
  }

  100% {
    opacity: 0;
    transform: translate(var(--spark-x), var(--spark-y)) rotate(var(--spark-rotate)) scale(1);
  }
}

@media (max-width: 640px) {
  .champion-celebration__card {
    padding: 24px 18px 20px;
  }

  .champion-celebration__close {
    top: 10px;
    right: 10px;
  }

  .champion-celebration__badge {
    width: 100%;
  }
}
</style>
