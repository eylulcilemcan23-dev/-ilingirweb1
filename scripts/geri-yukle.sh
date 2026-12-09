#!/usr/bin/env bash
# CilingirWeb geri yükleme betiği. Önce yedeğin bütünlüğünü doğrular, sonra açık onay ister.
#
# Kullanım:  scripts/geri-yukle.sh /yedek/dizini/cilingirweb-YYYYMMDD-HHMMSS
# Hedef veritabanı CILINGIRWEB_MYCNF dosyasındaki 'database' değeridir. Önce ayrı bir deneme
# veritabanına geri yükleyip kontrol etmeniz önerilir (bkz. docs/YEDEKLEME.md).
set -euo pipefail
umask 077

SOURCE="${1:-}"
APP_DIR="${CILINGIRWEB_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)}"
MYCNF="${CILINGIRWEB_MYCNF:-$HOME/.cilingirweb-yedek.cnf}"

fail() { echo "HATA: $*" >&2; exit 1; }

[[ -d "$SOURCE" && -f "$SOURCE/SHA256SUMS" ]] || fail "Geçerli bir yedek dizini verin."
[[ -f "$MYCNF" ]] || fail "MySQL kimlik dosyası bulunamadı: $MYCNF"
DB_NAME="$(sed -n 's/^database[[:space:]]*=[[:space:]]*//p' "$MYCNF" | head -n1)"
[[ -n "$DB_NAME" ]] || fail "$MYCNF içinde 'database = ...' satırı yok."

(cd "$SOURCE" && sha256sum -c --quiet SHA256SUMS) || fail "Yedek dosyaları bozuk veya değiştirilmiş."
gzip -t "$SOURCE/veritabani.sql.gz"

if [[ "${CILINGIRWEB_ONAY:-}" != "EVET" ]]; then
    read -r -p "'$DB_NAME' veritabanı ve site görselleri yedekle DEĞİŞTİRİLECEK. Devam için EVET yazın: " answer
    [[ "$answer" == "EVET" ]] || fail "İptal edildi."
fi

if [[ -f "$APP_DIR/artisan" ]]; then php "$APP_DIR/artisan" down --retry=60 || true; fi
trap '[[ -f "$APP_DIR/artisan" ]] && php "$APP_DIR/artisan" up || true' EXIT

gunzip -c "$SOURCE/veritabani.sql.gz" | mysql --defaults-extra-file="$MYCNF" "$DB_NAME"

if [[ -f "$SOURCE/site-media.tar.gz" ]]; then
    PRIVATE="$APP_DIR/storage/app/private"
    mkdir -p "$PRIVATE"
    if [[ -d "$PRIVATE/site-media" ]]; then
        mv "$PRIVATE/site-media" "$PRIVATE/site-media.onceki-$(date +%Y%m%d-%H%M%S)"
    fi
    tar -C "$PRIVATE" --no-same-owner --no-overwrite-dir -xzf "$SOURCE/site-media.tar.gz" site-media
fi

echo "Geri yükleme tamamlandı: $SOURCE"
