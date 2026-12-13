# Docker deployment with a locally managed Cloudflare Tunnel

The production stack is defined in `compose.yaml`: PHP 8.4-FPM, Nginx,
MySQL 8.4, and a Laravel queue worker. PHP dependencies and frontend assets
are built into images. Database and uploaded files use named volumes.
Only Nginx is published, on `127.0.0.1:8080`; the database has no host port.
The host cloudflared service remains the existing tunnel connector.

## Install Docker once (Ubuntu 24.04)

```bash
cd /home/arnur/projects/arnur-group
sudo bash deploy/install-docker.sh
```

No host PHP, MySQL, Node, or Nginx installation is needed. The older
`install-runtime.sh` and `nginx.conf.example` describe the host-runtime
alternative; do not use them for this Docker deployment.

## First installation

```bash
python3 deploy/docker/prepare-env.py
sudo docker compose config --quiet
sudo docker compose build
sudo docker compose up -d db app
sudo docker compose exec --user www-data app php artisan migrate --force
```

The environment preparation creates a private `.env` with random APP_KEY and
database passwords, never prints them, and refuses to overwrite existing files.
Keep that file backed up privately. Existing `.env` files must be checked for
DB_HOST=db, matching credentials, APP_ENV=production, APP_DEBUG=false, a valid
APP_KEY, and MYSQL_ROOT_PASSWORD. Compose additionally enforces production,
debug-off, DB_HOST=db and secure session cookies for app/worker.

For this **new database only**, initialize the current repository content:

```bash
sudo docker compose exec --user www-data app php artisan db:seed --force
sudo docker compose exec --user www-data app php artisan arnur:create-admin
sudo docker compose exec --user www-data app php artisan optimize
sudo docker compose up -d
```

Seeding populates all five companies and the existing example pages, articles,
products, projects and inquiries. Review example content before public launch.
Do not reseed an existing production database: the seeder updates content.
The create-admin command prompts privately for email and password. It can also
update an existing user, so use the intended administrator email.

## Cloudflare hostnames

Production uses a **locally managed Docker tunnel**. Follow
[cloudflare/README.md](cloudflare/README.md) for editing local hostname-to-port
rules, restarting the tunnel, and creating DNS routes through the CLI.
The deployed file is `.deploy-private/cloudflared/config.yml`. It maps arnur.id,
www, tech, 3d, 3dprint, sugar, store and admin to HTTP 127.0.0.1:8080.
Cloudflare provides public HTTPS; the original Host header selects the company.
The temporary test.arnur.id DNS record has been removed.

The primary CMS login URL is `https://arnur.id/admin`.
`https://admin.arnur.id/admin` is also available.

## Verify

```bash
sudo docker compose ps
curl --fail http://127.0.0.1:8080/up
curl --fail -H 'Host: tech.arnur.id' -H 'X-Forwarded-Proto: https' http://127.0.0.1:8080/
sudo docker compose logs --tail=100 app web worker
```

Then check public HTTPS on every hostname: correct company identity, CSS and
images, CMS login, tenant isolation, inquiries, uploads, sitemap and robots.
Laravel trusts loopback proxy headers. Nginx normalizes the FastCGI proxy address
to loopback since the origin is accessible only to host clients and the private
Compose network. Do not change the host port binding to 0.0.0.0 without reviewing
this trust configuration. Host-local processes and Docker administrators are
trusted. Confirm services recover after restarting Docker/the server.

## Updates and backups

Back up MySQL using mysqldump and the storage volume before migrations. Protect
backups and `.env`; preserve APP_KEY. Build updated images, stop the worker
before schema changes, recreate app, migrate, clear/rebuild Laravel caches,
then recreate web and worker. Runtime commands use `--user www-data` to avoid
root-owned Laravel cache files. Restarting the app clears its writable image
layer, including compiled caches, so re-run optimize after image recreation.

`sudo docker compose down` preserves data; `down -v` deletes database/uploads.
Do not run `down -v` on production. A SMTP provider must be configured before
email delivery; MAIL_MAILER=log is the initial setting. No scheduled application
tasks exist yet, so no scheduler container is needed.

## Validation status

The stack has been built, started and verified publicly on every configured
hostname. See [STATUS.md](STATUS.md) for completed checks and deployment details.
