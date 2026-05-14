# EPL-mini

A full-stack Premier League mini-season simulator built with Laravel 11 and Vue 3, with switchable dark and light themes in the SPA.

## Preview

<img src="docs/showcase/video/demo.gif" alt="EPL-mini demo" />

- [EPL-mini product snapshot dark](docs/showcase/images/product-shot.png)

- [EPL-mini product snapshot light](docs/showcase/images/product-shot-light.png)

- [Watch the demo video](docs/showcase/video/demo.mp4)

## Stack
- `backend/`: Laravel 11 API with repository/service pattern, simulation strategy, DTO/resource responses, PHPUnit tests, Pint, Larastan
- `frontend/`: Vue 3 + TypeScript SPA with Pinia, Vue Router, Vitest component/store tests, ESLint, and a persistent dark/light theme toggle
- `docker-compose.yml`: local one-command stack with MySQL 8, backend API, and static frontend

## Core Flow
1. Generate fixtures for the seeded 4-team catalog.
2. Review the 6-week double round-robin schedule.
3. Start the simulation and play week-by-week or all at once.
4. Unlock championship predictions in the final three weeks.
5. Edit played match scores and let the backend recalculate standings and predictions.
6. Reset the season and start over.

## API
- `GET /api/season`
- `POST /api/fixtures/generate` 
- `POST /api/simulation/play-next-week`
- `POST /api/simulation/play-all`
- `PATCH /api/results/{fixture}`
- `POST /api/reset`

## Local Development

### Backend
```bash
cd backend
cp .env.example .env
composer install
php artisan migrate
php artisan db:seed
php artisan serve
```

### Frontend
```bash
cd frontend
cp .env.example .env
npm install
npm run dev
```

### Docker
```bash
docker compose up --build
```

The local Docker stack will generate an in-memory `APP_KEY` at container startup if you do not provide one. If you want stable sessions across container restarts, set `APP_KEY` in your shell or a local root `.env` file before starting Docker.

After startup:
- Frontend: `http://localhost:4173`
- Backend API: `http://localhost:8000/api/season`

## Quality Commands

### Backend
```bash
cd backend
php artisan test
vendor/bin/pint --test
vendor/bin/phpstan analyse --memory-limit=1G
```

### Frontend
```bash
cd frontend
npm run test:run
npm run lint
npm run typecheck
npm run build
```

## Deployment Shape
- Frontend is designed to be deployed as a static bundle behind Nginx or any static host.
- Backend is designed to be deployed as a separate Dockerized Laravel API.
- Configure the frontend build with `VITE_API_BASE_URL`.
- Configure backend CORS with `FRONTEND_URL`.

## Production Deployment
- Hostinger VPS deployment is documented in `docs/deployment-hostinger.md`.
- The production stack lives in `docker-compose.prod.yml` and is separate from local development.
