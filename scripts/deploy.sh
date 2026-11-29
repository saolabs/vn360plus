#!/usr/bin/env bash
# Deploy commit hiện tại: kiểm tra, test, build, sao lưu, rsync, cài trên máy, kiểm tra.
# Dùng: npm run deploy   (cần Postgres test của máy dev đang chạy)
# Máy chủ chuẩn bị một lần: PHP 8.4-fpm (pool vn360plus), PostgreSQL, supervisor (vn360plus-reverb),
# nginx + certbot; .env production chỉ nằm trên máy (DEPLOY_DEST/.env), không bao giờ rsync đè.
set -euo pipefail
cd "$(dirname "$0")/.."

# Thông tin máy chủ không vào git: .deploy.env bị ignore (xem .deploy.env.example).
[[ -f .deploy.env ]] && source .deploy.env
: "${DEPLOY_HOST:?Thiếu DEPLOY_HOST, tạo .deploy.env từ .deploy.env.example}"
: "${DEPLOY_DEST:?Thiếu DEPLOY_DEST}"
: "${DEPLOY_ORIGIN:?Thiếu DEPLOY_ORIGIN}"
[[ "$DEPLOY_DEST" =~ ^/var/www/[A-Za-z0-9_.-]+$ ]] || { echo 'DEPLOY_DEST phải là một thư mục ngay dưới /var/www' >&2; exit 1; }

[[ -z "$(git status --porcelain)" ]] || { echo '✗ Còn thay đổi chưa commit.' >&2; git status --short >&2; exit 1; }
git pull --ff-only --quiet
[[ -z "$(git log '@{u}..' --oneline)" ]] || { echo '✗ Còn commit chưa push.' >&2; exit 1; }
REV="$(git rev-parse --short HEAD)"
echo "→ Deploy commit $REV: $(git log -1 --format=%s)"

php artisan test --compact
npx vitest run
npm run build:all

# Lần đầu chưa có gì để sao lưu. Giữ 5 bản gần nhất, chỉ root đọc được.
ssh "$DEPLOY_HOST" "DEST='$DEPLOY_DEST' REV='$REV' bash -s" <<'BACKUP'
set -euo pipefail
[[ -f "$DEST/.deployed-revision" ]] || exit 0
umask 077
dir="/var/backups/vn360plus/$(date -u +%Y%m%dT%H%M%SZ)-$REV"
ls -1d /var/backups/vn360plus/20* 2>/dev/null | sort | head -n -4 | xargs -r rm -rf
mkdir -p "$dir"
tar -czf "$dir/application.tar.gz" -C "$DEST" --exclude='./vendor' --exclude='./storage/framework' --exclude='./storage/logs' .
sudo -u postgres pg_dump -Fc vn360plus > "$dir/database.dump"
test -s "$dir/database.dump"
echo "Backup: $dir"
cd "$DEST" && sudo -u vn360plus php8.4 artisan down --retry=30
BACKUP

rsync -az --delete \
    --exclude /.git/ --exclude /node_modules/ --exclude /vendor/ --exclude '/.env*' --exclude /.deploy.env \
    --exclude /tests/ --exclude /.codegraph/ --exclude /public/hot --exclude /public/storage \
    --exclude '/storage/app/*' --exclude '/storage/framework/*/*' --exclude '/storage/logs/*' \
    --exclude /storage/framework/down --exclude /storage/framework/maintenance.php \
    --exclude '/bootstrap/cache/*.php' --exclude .phpunit.result.cache --exclude .DS_Store \
    ./ "$DEPLOY_HOST:$DEPLOY_DEST/"

ssh "$DEPLOY_HOST" "DEST='$DEPLOY_DEST' REV='$REV' bash -s" <<'REMOTE'
set -euo pipefail
cd "$DEST"
chown -R vn360plus:vn360plus "$DEST"
# nginx (www-data) phải đọc được cây public.
chmod 0755 "$DEST"
chmod -R a+rX public
run() { sudo -u vn360plus -H env COMPOSER_HOME=/tmp/composer-vn360plus "$@"; }
run php8.4 /usr/local/bin/composer install --no-dev --optimize-autoloader --no-interaction --quiet
mkdir -p storage/app/public storage/framework/{cache/data,sessions,views} storage/logs
chown -R vn360plus:vn360plus storage bootstrap/cache
chmod 0755 storage storage/app storage/app/public
# APP_KEY chỉ sinh một lần.
grep -q '^APP_KEY=base64:' .env || run php8.4 artisan key:generate --force
# Cache nằm trong database: lần cài đầu chưa có bảng, nên chỉ xóa cấu hình đã cache trước khi migrate.
run php8.4 artisan config:clear
run php8.4 artisan migrate --force
run php8.4 artisan optimize:clear
[[ -L public/storage ]] || run php8.4 artisan storage:link
run php8.4 artisan saola:permission:sync
run php8.4 artisan admin:lang:sync
run php8.4 artisan saola:assets
run php8.4 artisan config:cache
supervisorctl restart vn360plus-reverb >/dev/null
systemctl reload php8.4-fpm
run php8.4 artisan up
printf '%s\n' "$REV" > .deployed-revision
REMOTE

# Kiểm tra ngay trên máy chủ, đúng cả khi DNS chưa trỏ về.
domain="${DEPLOY_ORIGIN#*://}"
for path in / /cong-dong /static/saola/y360.css; do
    code="$(ssh "$DEPLOY_HOST" "curl -skL -o /dev/null -w '%{http_code}' --resolve '$domain:80:127.0.0.1' --resolve '$domain:443:127.0.0.1' 'http://$domain$path'")"
    echo "  $code $domain$path"
    [[ "$code" == 200 ]] || { echo '✗ Có đường dẫn không trả 200' >&2; exit 1; }
done
echo "✓ $DEPLOY_ORIGIN đang chạy commit $REV"
