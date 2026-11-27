#!/usr/bin/env bash
# Deploy Saola SPA to production server, keeping an automatic backup.
set -euo pipefail
cd "$(dirname "$0")/.."

[[ -f .deploy.env ]] && source .deploy.env
: "${DEPLOY_HOST:?Create .deploy.env from .deploy.env.example}"
: "${DEPLOY_DEST:?Set DEPLOY_DEST in .deploy.env}"
: "${DEPLOY_ORIGIN:-https://saola.saolabs.org}"

[[ "$DEPLOY_DEST" =~ ^/[A-Za-z0-9_./-]+$ && "$DEPLOY_DEST" != / && "$DEPLOY_DEST" != /var/www ]] || { echo 'Invalid deployment directory' >&2; exit 1; }

echo "==> 1. Building Saola Standalone SPA..."
npm run dist:web

BACKUP_DIR="$(dirname "$DEPLOY_DEST")/.saola-backups"
REV="$(git rev-parse --short HEAD 2>/dev/null || echo "prod")"
BACKUP="$BACKUP_DIR/$(date -u +%Y%m%dT%H%M%SZ)-$REV.tar.gz"

echo "==> 2. Creating backup on remote server..."
ssh -o BatchMode=yes -o ConnectTimeout=15 "$DEPLOY_HOST" "mkdir -p '$DEPLOY_DEST' '$BACKUP_DIR' && (test -z \"\$(ls -A '$DEPLOY_DEST')\" || tar -C '$DEPLOY_DEST' -czf '$BACKUP' .)"
echo "Remote backup saved to: $BACKUP"

echo "==> 3. Syncing assets to $DEPLOY_HOST:$DEPLOY_DEST/..."
rsync -az --delay-updates --delete --exclude saola-dist.json dist/web/ "$DEPLOY_HOST:$DEPLOY_DEST/"
ssh "$DEPLOY_HOST" "chown -R www-data:www-data '$DEPLOY_DEST'"

echo "==> 4. Verifying production URL: $DEPLOY_ORIGIN..."
code="$(curl -sS --max-time 20 -L -o /dev/null -w '%{http_code}' "$DEPLOY_ORIGIN")"
echo "HTTP Status: $code"

if [[ "$code" == "200" ]]; then
    echo "==> DEPLOY SUCCESSFUL: $DEPLOY_ORIGIN is now live!"
else
    echo "==> ERROR: Verification failed with HTTP status $code" >&2
    exit 1
fi

