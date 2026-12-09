#!/usr/bin/env bash
# CilingirWeb cPanel kurulum paketi üretir: Composer bağımlılıkları (geliştirme hariç),
# derlenmiş CSS/JS ve Filament dosyaları dahil, gizli bilgi ve demo verisi hariç.
#
# Kullanım:  scripts/paket-olustur.sh [SÜRÜM] [ÇIKTI_DİZİNİ]
# Gereken araçlar: git, php 8.3+, composer 2, node 22+, npm, zip, sha256sum
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
VERSION="${1:-$(git -C "$ROOT" describe --tags --always --dirty)}"
OUT_DIR="${2:-$ROOT/dist}"
NAME="CilingirWeb-$VERSION"
WORK="$(mktemp -d)"
STAGE="$WORK/cilingirweb"
trap 'rm -rf "$WORK"' EXIT

fail() { echo "HATA: $*" >&2; exit 1; }
[[ -z "$(git -C "$ROOT" status --porcelain --untracked-files=no)" ]] || echo "UYARI: Çalışma alanında commit'lenmemiş değişiklik var; paket yalnızca commit'lenmiş dosyaları içerir." >&2

echo "1/6 Commit'lenmiş dosyalar kopyalanıyor ($(git -C "$ROOT" rev-parse --short HEAD))"
mkdir -p "$STAGE"
git -C "$ROOT" archive HEAD | tar -x -C "$STAGE"

echo "2/6 Composer üretim bağımlılıkları"
(cd "$STAGE" && COMPOSER_ALLOW_SUPERUSER=1 composer install --no-dev --prefer-dist --optimize-autoloader --classmap-authoritative --no-interaction --no-progress --no-scripts -q)
(cd "$STAGE" && COMPOSER_ALLOW_SUPERUSER=1 composer dump-autoload --no-dev --classmap-authoritative -q)

echo "3/6 CSS ve JavaScript üretim derlemesi"
(cd "$STAGE" && npm ci --no-audit --no-fund --silent && npm run build --silent)

echo "4/6 Filament panel dosyaları"
(cd "$STAGE" && cp .env.uretim.example .env && APP_KEY="base64:$(head -c32 /dev/urandom | base64)" DB_CONNECTION=sqlite DB_DATABASE=:memory: \
    php artisan package:discover -q && APP_KEY="base64:$(head -c32 /dev/urandom | base64)" DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan filament:assets -q && rm -f .env)

echo "5/6 Geliştirme dosyaları ve önbellekler temizleniyor"
(cd "$STAGE" && rm -rf node_modules tests docs/ekran-goruntuleri phpunit.xml vite.config.js package.json package-lock.json \
    .editorconfig .gitattributes .gitignore resources/css resources/js bootstrap/cache/*.php .env .env.example \
    database/database.sqlite storage/logs/*.log && find storage -type f ! -name .gitignore -delete \
    && find vendor -type d -name .git -prune -exec rm -rf {} + \
    && find vendor -mindepth 3 -maxdepth 4 -type d \( -iname tests -o -iname test -o -name test_files -o -name .github -o -iname fixtures \) -prune -exec rm -rf {} +)
for f in public/build/manifest.json public/css/filament public/js/filament vendor/autoload.php .env.uretim.example kurulum/public_html-index.php; do
    [[ -e "$STAGE/$f" ]] || fail "Pakette eksik: $f"
done

echo "6/6 Gizli bilgi taraması ve ZIP"
"$ROOT/scripts/paket-denetle.sh" "$STAGE"
mkdir -p "$OUT_DIR"
rm -f "$OUT_DIR/$NAME.zip"
(cd "$WORK" && zip -qr -X "$OUT_DIR/$NAME.zip" cilingirweb)
(cd "$OUT_DIR" && sha256sum "$NAME.zip" > "$NAME.zip.sha256")
echo "Paket hazır: $OUT_DIR/$NAME.zip ($(du -h "$OUT_DIR/$NAME.zip" | cut -f1))"
