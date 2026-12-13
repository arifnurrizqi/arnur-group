# Locally managed Cloudflare Tunnel in Docker

The owner requested hostname-to-port routing in a local file. This setup creates
one locally managed tunnel named `arnur-group-local`, runs it as a Docker
container, and routes the application's DNS records to it from the CLI. Public
hostname routes do not need to be configured in the Cloudflare dashboard.

## First setup

1. Authorize the server with `cloudflared tunnel login`, choosing arnur.id.
   Cloudflared saves the account certificate at
   `/home/arnur/.cloudflared/cert.pem`. Do not copy it into the repository/image.
2. Run `bash deploy/cloudflare/migrate-local.sh` as arnur, without sudo.

The script requires the existing application at 127.0.0.1:8080. It creates
private credentials/config under `.deploy-private/cloudflared` (ignored by Git
and Docker build context), starts the optional Compose `tunnel` service and
waits for its readiness endpoint before changing DNS. The account certificate
is used on the host for creation/DNS operations; it is not mounted in the tunnel
container. The service requires only its tunnel-specific credentials.

DNS changes are restricted to arnur.id, www, tech, 3d, 3dprint, sugar, store and
admin. The script overwrites existing DNS routes for those names. Other app
hostnames, including hydroflow and std, are not changed. If a DNS operation
fails partway, re-run the script to complete the remaining records; the new
healthy tunnel stays connected. It reuses its local credentials and does not
recreate the tunnel. Existing host cloudflared.service remains running on its
own tunnel while the new tunnel is introduced; it is not replaced or stopped.

## Local routing

Edit `.deploy-private/cloudflared/config.yml`. Each ingress rule pairs a
hostname with a service URL, for example:

```yaml
ingress:
  - hostname: arnur.id
    service: http://127.0.0.1:8080
  - hostname: tech.arnur.id
    service: http://127.0.0.1:8080
  - service: http_status:404
```

The generated file includes the tunnel UUID, credentials path and all app
hostnames from `config.yml.template`. This Laravel application uses one origin
port for all its company sites; their Host headers select the company.
Unrelated future applications can use other origin ports. The container uses
host networking so 127.0.0.1 refers to this server. It runs as UID/GID 1000
with dropped capabilities and a read-only filesystem/config mount.

Validate changes with `cloudflared tunnel --config .deploy-private/cloudflared/config.yml ingress validate`,
then apply them with `sg docker -c 'docker compose --profile tunnel restart tunnel'`.
For new domains, add ingress and run
`cloudflared tunnel route dns <UUID> <hostname>` once, using the local login certificate.
The CNAME target must be the UUID from this locally managed tunnel.

## Verify and operate

```bash
sg docker -c 'docker compose --profile tunnel ps'
sg docker -c 'docker compose --profile tunnel logs --tail=50 tunnel'
curl --fail http://127.0.0.1:20242/ready
curl --fail https://arnur.id/
```

The tunnel service has restart policy unless-stopped. It is behind the `tunnel`
Compose profile to avoid starting it before credentials exist; use
`docker compose --profile tunnel up -d` when recreating the full deployment.
Before retiring the old host service, verify all public websites and check
whether any remaining hostnames still depend on its tunnel. Keep private
backups of the generated config and tunnel credentials. Deleting that JSON
file loses the ability to start this tunnel from this server.

Official setup reference:
https://developers.cloudflare.com/tunnel/features/locally-managed-tunnels/create-local-tunnel/
