# Deployment status — 2026-11-10

## Online and verified

- https://arnur.id — Arnur Group
- https://www.arnur.id — Arnur Group
- https://tech.arnur.id — Arnur Tech
- https://3d.arnur.id — Arnur 3D Print
- https://3dprint.arnur.id — compatible 3D hostname
- https://sugar.arnur.id — Arnur Sugar
- https://store.arnur.id — Arnur Store
- https://admin.arnur.id/admin/login — CMS
- https://arnur.id/admin/login — CMS on the main domain

All public hostnames were checked over HTTPS with expected page content. A real
Livewire login was verified on arnur.id, followed by authenticated dashboard
requests for all five companies. Administrator email: arifnurrizqi@gmail.com.
The initial random password remains in `.deploy-private/initial-admin.json`,
mode 600 in a private directory; it was never printed in tool/chat output.

## Runtime and local tunnel

Docker services app (PHP 8.4), web (Nginx), db (MySQL 8.4), worker and tunnel
are running with restart policy unless-stopped. Web and database health checks
pass. Database/uploads use persistent volumes. Only the application origin is
published, on host loopback 127.0.0.1:8080. No host database port is published.

The tunnel is locally managed and runs in Docker with host networking:

- Name: arnur-group-local
- UUID: 21c9fbe2-a069-49e7-a807-524b9f7a8380
- Routing: `.deploy-private/cloudflared/config.yml`
- Credentials: `.deploy-private/cloudflared/credentials.json`
- Template/runbook: `deploy/cloudflare/`
- Compose profile/service: tunnel
- Readiness endpoint: http://127.0.0.1:20242/ready (4 ready connections verified)

Application DNS now points at that tunnel. www previously had an A record to
13.52.188.95; that single record was backed up privately and changed to the
tunnel CNAME. test.arnur.id's temporary DNS record was backed up and removed.
Hydroflow, std and other application hostnames were not modified. The previous
host cloudflared service remains running but no longer handles these production
app hostnames. It has not been deleted or stopped.

## Checks

- PHPUnit passed in an isolated SQLite in-memory container: 8 tests, 35 assertions.
- Production migrations ran successfully on MySQL 8.4.
- Expected company identities and HTTPS canonical URLs were verified per host.
- Dynamic sitemap XML was parsed and checked for all five companies.
- Public upload retrieval and inquiry persistence/company assignment passed;
  temporary verification uploads and inquiries were removed afterward.
- Origin requests for .env are denied; uploaded PHP is not executed.
- Shell syntax, cloudflared ingress matching, Compose validation and Git
  whitespace checks pass. Private credentials/config are ignored by Git/builds.

## Operations

Follow deploy/cloudflare/README.md for routing edits. Apply local changes with:

    sg docker -c 'docker compose --profile tunnel restart tunnel'

Use `docker compose --profile tunnel up -d` when starting/recreating the full
stack. Keep private backups of .env, database, uploads and tunnel credentials.
Do not delete volumes, regenerate APP_KEY or reseed production content on updates.
