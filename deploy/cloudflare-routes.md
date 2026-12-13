# Cloudflare routing

Production now uses a **locally managed tunnel in Docker**.
See [cloudflare/README.md](cloudflare/README.md) for configuration and commands.

Local tunnel UUID: `21c9fbe2-a069-49e7-a807-524b9f7a8380`.
The deployed routing file is `.deploy-private/cloudflared/config.yml`.
All Arnur Group website hostnames map to `http://127.0.0.1:8080` and keep their
original Host headers, allowing Laravel to select the company.

The DNS CNAME target for these hostnames is:
`21c9fbe2-a069-49e7-a807-524b9f7a8380.cfargotunnel.com` (proxied).

Supported hostnames: arnur.id, www.arnur.id, tech.arnur.id, 3d.arnur.id,
3dprint.arnur.id, sugar.arnur.id, store.arnur.id, admin.arnur.id.
The temporary test.arnur.id DNS record has been removed.

Routing changes are made locally. New DNS routes can be created with
`cloudflared tunnel route dns <UUID> <hostname>` after a local CLI login;
no dashboard public-hostname configuration is required for this local tunnel.

Cloudflare provides public TLS. The HTTP origin is loopback-only. The primary
CMS URL is https://arnur.id/admin; https://admin.arnur.id/admin also works.
Other application hostnames and the old host tunnel service were not changed.
