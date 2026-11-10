#!/usr/bin/env bash
# Install runtime only; does not change cloudflared, DNS, or application data.
set -euo pipefail
if [[ $EUID -ne 0 ]]; then
    echo "Run with sudo bash deploy/install-runtime.sh" >&2
    exit 1
fi
. /etc/os-release
if [[ "$ID" != ubuntu || "$VERSION_ID" != 24.04 ]]; then
    echo "This script targets Ubuntu 24.04 only." >&2
    exit 1
fi
apt-get update
apt-get install -y software-properties-common ca-certificates curl unzip
# Ubuntu 24.04's stock PHP 8.3 cannot satisfy this repository's lockfile.
add-apt-repository -y ppa:ondrej/php
apt-get update
apt-get install -y php8.4-cli php8.4-fpm php8.4-mysql php8.4-mbstring     php8.4-xml php8.4-curl php8.4-zip php8.4-intl php8.4-bcmath     php8.4-gd php8.4-sqlite3 nginx mysql-server composer rsync
systemctl enable --now php8.4-fpm mysql nginx
php8.4 -r 'if (version_compare(PHP_VERSION, "8.4.1", "<")) { exit(1); } echo "PHP runtime ready: ", PHP_VERSION, PHP_EOL;'
echo "Runtime installed. Application configuration and Cloudflare routes are next."
