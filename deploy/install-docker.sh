#!/usr/bin/env bash
# Install Ubuntu's Docker engine and Compose v2; preserve existing installations.
set -euo pipefail
if [[ $EUID -ne 0 ]]; then
    echo "Run with sudo bash deploy/install-docker.sh" >&2
    exit 1
fi
. /etc/os-release
[[ "$ID" == ubuntu && "$VERSION_ID" == 24.04 ]] || { echo "Ubuntu 24.04 required" >&2; exit 1; }
apt-get update
apt-get install -y docker.io docker-compose-v2
systemctl enable --now docker
docker version
docker compose version
