#!/usr/bin/env bash
# Provision a locally managed Docker tunnel, then move only Arnur Group DNS.
set -euo pipefail
umask 077
project_dir="$(cd -- "$(dirname -- "${BASH_SOURCE[0]}")/../.." && pwd)"
cd "$project_dir"
if [[ $(id -u) -ne 1000 || $(id -g) -ne 1000 ]]; then
    echo 'Run this script as arnur (UID/GID 1000), without sudo.' >&2
    exit 1
fi
local_dir="$project_dir/.deploy-private/cloudflared"
credentials="$local_dir/credentials.json"
config="$local_dir/config.yml"
cert=/home/arnur/.cloudflared/cert.pem
cloudflared_bin="$(command -v cloudflared)"
unset TUNNEL_TOKEN TUNNEL_TOKEN_FILE TUNNEL_CRED_CONTENTS TUNNEL_CRED_FILE
if [[ ! -s "$cert" ]]; then
    echo 'Cloudflare authorization required. Run cloudflared tunnel login first.' >&2
    exit 1
fi
curl -fsS --max-time 10 -H 'Host: arnur.id' http://127.0.0.1:8080/up >/dev/null
install -d -m 700 "$local_dir"
if [[ ! -s "$credentials" ]]; then
    "$cloudflared_bin" tunnel --origincert "$cert" create \
        --credentials-file "$credentials" arnur-group-local
fi
chmod 600 "$credentials"
tunnel_id="$(python3 - "$credentials" <<'PYCODE'
import json, sys, uuid
with open(sys.argv[1]) as f:
    data = json.load(f)
assert data.get('AccountTag') and data.get('TunnelSecret'), 'Invalid credentials file'
print(uuid.UUID(data['TunnelID']))
PYCODE
)"
if [[ -f "$config" ]]; then
    backup_dir="$local_dir/backups/$(date -u +%Y%m%dT%H%M%SZ)"
    install -d -m 700 "$backup_dir"
    cp -p "$config" "$backup_dir/config.yml"
fi
staged_config="$(mktemp "$local_dir/.config.XXXXXX")"
trap 'rm -f "$staged_config"' EXIT
sed "s/__TUNNEL_ID__/$tunnel_id/g" \
    "$project_dir/deploy/cloudflare/config.yml.template" > "$staged_config"
"$cloudflared_bin" tunnel --config "$staged_config" ingress validate
mv "$staged_config" "$config"
chmod 600 "$config"
sg docker -c 'docker compose --profile tunnel config --quiet'
sg docker -c 'docker compose --profile tunnel up -d --no-deps tunnel'
ready=false
for attempt in {1..45}; do
    if curl -fsS --max-time 2 http://127.0.0.1:20242/ready >/dev/null; then
        ready=true
        break
    fi
    sleep 2
done
if [[ "$ready" != true ]]; then
    echo 'New tunnel not ready. Existing tunnel and DNS have not been changed.' >&2
    echo "Inspect: sg docker -c 'docker compose --profile tunnel logs --tail=50 tunnel'" >&2
    exit 1
fi
# Explicit allowlist: do not touch Hydroflow, std, or other applications.
for hostname in arnur.id www.arnur.id tech.arnur.id 3d.arnur.id \
    3dprint.arnur.id sugar.arnur.id store.arnur.id admin.arnur.id; do
    "$cloudflared_bin" tunnel --origincert "$cert" route dns \
        --overwrite-dns "$tunnel_id" "$hostname"
done
printf 'Local tunnel connected: %s\n' "$tunnel_id"
echo 'Configuration: .deploy-private/cloudflared/config.yml'
echo 'Docker service: tunnel (profile: tunnel)'
echo 'Previous host cloudflared.service remains running for existing routes.'
echo 'DNS now targets the local tunnel. Public HTTPS verification is next.'
