#!/usr/bin/env bash
# CilingirWeb yedekleme betiği: MySQL veritabanı + yüklenen site görselleri.
# Yedekler herkese açık dizinlerin DIŞINDA, yalnızca hesap sahibinin okuyabileceği şekilde saklanır.
#
# Kullanım:  scripts/yedekle.sh
# Ortam değişkenleri (isteğe bağlı):
#   CILINGIRWEB_DIR       Laravel proje kökü (varsayılan: betiğin bir üst dizini)
#   CILINGIRWEB_YEDEK_DIR Yedek dizini (varsayılan: $HOME/cilingirweb-yedekler)
#   CILINGIRWEB_MYCNF     MySQL kimlik dosyası (varsayılan: $HOME/.cilingirweb-yedek.cnf, izin 600)
#   CILINGIRWEB_SAKLA_GUN Kaç günlük yedek tutulacağı (varsayılan: 14)
set -euo pipefail
umask 077

APP_DIR="${CILINGIRWEB_DIR:-$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)}"
BACKUP_DIR="${CILINGIRWEB_YEDEK_DIR:-$HOME/cilingirweb-yedekler}"
MYCNF="${CILINGIRWEB_MYCNF:-$HOME/.cilingirweb-yedek.cnf}"
KEEP_DAYS="${CILINGIRWEB_SAKLA_GUN:-14}"
STAMP="$(date +%Y%m%d-%H%M%S)"

fail() { echo "HATA: $*" >&2; exit 1; }

[[ -f "$MYCNF" ]] || fail "MySQL kimlik dosyası bulunamadı: $MYCNF"
[[ "$(stat -c %a "$MYCNF")" =~ ^[46]00$ ]] || fail "$MYCNF izinleri 600 olmalı (chmod 600 $MYCNF)."
case "$(realpath -m "$BACKUP_DIR")/" in
    "$(realpath -m "$APP_DIR")"/*|*/public_html/*|*/www/*) fail "Yedek dizini web kökü veya proje içinde olamaz: $BACKUP_DIR" ;;
esac

DB_NAME="$(sed -n 's/^database[[:space:]]*=[[:space:]]*//p' "$MYCNF" | head -n1)"
[[ -n "$DB_NAME" ]] || fail "$MYCNF içinde [cilingirweb] bölümüne 'database = ...' satırı ekleyin."

mkdir -p "$BACKUP_DIR"
chmod 700 "$BACKUP_DIR"
TARGET="$BACKUP_DIR/cilingirweb-$STAMP"
mkdir "$TARGET"

mysqldump --defaults-extra-file="$MYCNF" --single-transaction --quick --routines --triggers \
    --no-tablespaces --default-character-set=utf8mb4 "$DB_NAME" | gzip -9 > "$TARGET/veritabani.sql.gz"

MEDIA="$APP_DIR/storage/app/private/site-media"
if [[ -d "$MEDIA" ]]; then
    tar -C "$APP_DIR/storage/app/private" -czf "$TARGET/site-media.tar.gz" site-media
fi

(cd "$TARGET" && sha256sum ./*.gz > SHA256SUMS)
gzip -t "$TARGET/veritabani.sql.gz"

find "$BACKUP_DIR" -maxdepth 1 -type d -name 'cilingirweb-*' -mtime +"$KEEP_DAYS" -exec rm -rf {} +

echo "Yedek tamamlandı: $TARGET"
