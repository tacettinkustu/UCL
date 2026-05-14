# Hostinger VPS Deployment

This repository now ships with a separate production deployment path for Hostinger VPS + Docker Manager + GitHub Actions.

## Architecture

- `https://example.com` serves the Vue frontend container.
- `https://api.example.com` serves the Laravel API through an Nginx + PHP-FPM pair.
- MySQL stays private inside the Docker network and is not published on the host.
- SSL termination is handled by Hostinger's Traefik project with Let's Encrypt.
- GitHub Actions deploys `docker-compose.prod.yml` to Hostinger Docker Manager.

## Files Used for Production

- `docker-compose.prod.yml`
- `backend/Dockerfile.prod`
- `backend/docker/nginx/default.conf`
- `backend/docker/php/production.ini`
- `.github/workflows/deploy.yml`
- `.env.production.example`
- `backend/.env.production.example`
- `frontend/.env.production.example`

## Hostinger Prerequisites

1. Provision a Hostinger VPS with the Docker template installed.
2. In Hostinger Docker Manager, deploy the Traefik project template first.
3. Confirm the shared Traefik Docker network name.
   By default this setup assumes `traefik-proxy`, matching Hostinger's Traefik example.
   If your Traefik project uses a different external network name, set `TRAEFIK_NETWORK` in GitHub.
4. If the GitHub repository is private, add a deploy key on the VPS and register the public key in the repository's Deploy Keys page.

## DNS Records

Create DNS records before the first production deploy:

- `A` record for `@` pointing to the VPS public IPv4 address.
- `A` record for `api` pointing to the same VPS public IPv4 address.
- Optional: `AAAA` records if your VPS is reachable over IPv6.

Traefik uses those hostnames to issue and renew Let's Encrypt certificates.

## GitHub Environment Setup

Create a GitHub environment named `production`, then add these values there.

### Required secrets

- `HOSTINGER_API_KEY`
- `APP_KEY`
- `DB_PASSWORD`
- `MYSQL_ROOT_PASSWORD`

### Required variables

- `HOSTINGER_VM_ID`
- `HOSTINGER_PROJECT_NAME`
- `FRONTEND_DOMAIN`
- `API_DOMAIN`
- `DB_DATABASE`
- `DB_USERNAME`

### Optional variables

- `LEAGUE_PREDICTION_ITERATIONS`
  Defaults to `500`.
- `TRAEFIK_NETWORK`
  Defaults to `traefik-proxy`.
- `TRAEFIK_CERT_RESOLVER`
  Defaults to `letsencrypt`.
- `TRAEFIK_ROUTER_PREFIX`
  Defaults to `mini-league`.

The workflow derives these runtime values automatically:

- `APP_URL=https://<API_DOMAIN>`
- `FRONTEND_URL=https://<FRONTEND_DOMAIN>`
- `VITE_API_BASE_URL=https://<API_DOMAIN>/api`

## Deployment Flow

The production workflow lives at `.github/workflows/deploy.yml`.

- A push to `main` triggers a deployment.
- `workflow_dispatch` allows a manual deploy from the GitHub Actions UI.
- The workflow uploads `docker-compose.prod.yml` to Hostinger using the official Hostinger GitHub Action and injects the production environment values at deploy time.

## First Deployment

1. Deploy the Traefik project in Hostinger Docker Manager.
2. Point DNS for `example.com` and `api.example.com` at the VPS.
3. Add the GitHub `production` environment secrets and variables.
4. Push the repository to `main`, or run the `Deploy to Hostinger VPS` workflow manually.
5. After the stack is live, open the `backend` container terminal in Docker Manager and run:

```bash
php artisan migrate --force
```

Do not run `php artisan db:seed` in production unless you intentionally want seeded data.

## Rolling Out Configuration Changes

- For Docker or application code changes, commit to `main` and let the workflow redeploy.
- For environment-only changes, update the GitHub `production` environment values, then rerun the workflow manually from GitHub Actions.
- If you rename domains or the Traefik network, update the matching GitHub variables before redeploying.

## Logs and Troubleshooting

Use Hostinger Docker Manager for routine inspection:

- Open the project logs for `frontend`, `backend-web`, `backend`, or `mysql`.
- Use the container terminal for ad hoc Laravel commands.
- Check Traefik logs in the separate Traefik project when routing or certificate issuance fails.

Common checks:

- `frontend` should serve the built SPA without redirect loops.
- `backend-web` should answer on the API domain and forward PHP requests to `backend`.
- `mysql` should remain internal only and should not expose a public port.

## Safe Migration Procedure

Run database migrations only after a deployment that includes schema changes:

```bash
php artisan migrate --force
```

Run that command from the `backend` container terminal in Docker Manager.

If a deployment does not change the database schema, skip migrations.

## Verification Checklist

After each production deploy:

1. Open `https://example.com`.
2. Confirm the SPA loads and client-side routing still works.
3. Request `https://api.example.com/api/season`.
4. Confirm the API returns JSON successfully.
5. Review Traefik, `frontend`, and `backend-web` logs for startup errors.

## Local Development

Local development is still driven by the existing root `docker-compose.yml` and the existing backend/frontend development commands. The Hostinger production files do not replace the local workflow.
