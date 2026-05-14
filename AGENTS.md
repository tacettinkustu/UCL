# AGENTS.md

## Project Intent
- This repository is a showcase implementation of the Insider One Champions League simulation brief.
- The backend is a Laravel 11 API under `backend/`.
- The frontend is a Vue 3 + TypeScript SPA under `frontend/`.
- The main evaluation targets are architecture quality, repository/service discipline, component quality, tests, and Dockerized delivery.

## Architectural Rules
- Keep controllers thin. HTTP controllers should delegate orchestration to application/domain services.
- Keep database access behind repository interfaces bound in `AppServiceProvider`.
- Keep simulation logic inside strategy/service classes. Do not place match calculation rules inside controllers or Eloquent models.
- Standings must always be derived from fixtures + results. Do not introduce a persisted standings table.
- Manual score edits must flow through the backend and recompute the season snapshot from the source of truth.

## Backend Conventions
- Domain code lives in `app/Domain/League`.
- Persistence implementations live in `app/Infrastructure/Persistence/Eloquent`.
- API payloads are shaped through DTOs and `SeasonStateResource`.
- Use `LeagueException` for business-rule failures that should surface as `422`.

## Frontend Conventions
- The API is the single source of truth. Avoid local reimplementation of standings or prediction logic.
- Keep visual sections split into focused components:
  - `StandingsTable`
  - `WeeklyFixturesPanel`
  - `PredictionTable`
  - `SimulationControls`
  - `ResultEditorModal`
  - `WeekResultsTimeline`
- Keep async orchestration in the Pinia store. Keep components presentational when possible.

## Quality Gates
- Backend tests: `cd backend && php artisan test`
- Backend formatting: `cd backend && vendor/bin/pint --test`
- Backend static analysis: `cd backend && vendor/bin/phpstan analyse --memory-limit=1G`
- Frontend tests: `cd frontend && npm run test:run`
- Frontend lint: `cd frontend && npm run lint`
- Frontend typecheck: `cd frontend && npm run typecheck`
- Frontend production build: `cd frontend && npm run build`

## Delivery Defaults
- Local Docker stack uses MySQL 8, backend on `http://localhost:8000`, frontend on `http://localhost:4173`.
- Frontend build reads `VITE_API_BASE_URL`.
- Backend CORS reads `FRONTEND_URL`.
