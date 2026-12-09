#!/usr/bin/env bash
# Kurulum paketi dizininde gizli bilgi, yerel veri ve demo/test artığı olmadığını doğrular.
# Kullanım: scripts/paket-denetle.sh <paket-dizini>
set -euo pipefail
DIR="${1:?Paket dizini verin}"
problems=0
report() { echo "GİZLİ BİLGİ DENETİMİ: $*" >&2; problems=$((problems+1)); }

while IFS= read -r f; do report "yasaklı dosya: ${f#$DIR/}"; done < <(find "$DIR" \( -name '.env' -o -name '.env.backup' -o -name '.env.production' \
    -o -name '*.sqlite' -o -name '*.sqlite3' -o -name '*.sql' -o -name '*.sql.gz' -o -name '*.pem' -o -name '*.key' -o -name 'id_rsa*' \
    -o -name '*.log' -o -name 'auth.json' -o -name '.cilingirweb-yedek.cnf' -o -name 'ilk-yonetici-bilgisi.txt' -o -name '.phpunit.result.cache' \) -print)

# Uygulama kodu ve yapılandırmada dolu anahtar/parola değeri olmamalı (vendor ve derleme çıktıları hariç).
if grep -rInE '^(APP_KEY=base64:|DB_PASSWORD=.+|MAIL_PASSWORD=[^n]|AWS_SECRET_ACCESS_KEY=.+|REDIS_PASSWORD=[^n])' \
    --include='.env*' "$DIR" 2>/dev/null; then report "örnek .env dosyasında dolu gizli değer"; fi
if grep -rInE '(BEGIN (RSA |EC |OPENSSH )?PRIVATE KEY|ghp_[A-Za-z0-9]{20,}|github_pat_|sk-[A-Za-z0-9]{32,}|AKIA[0-9A-Z]{16})' \
    "$DIR" --exclude-dir=node_modules --exclude=paket-denetle.sh 2>/dev/null | head -5; then report "anahtar benzeri dize"; fi
[[ -z "$(find "$DIR/storage" -type f ! -name .gitignore 2>/dev/null)" ]] || report "storage dizininde çalışma verisi var"
[[ ! -d "$DIR/node_modules" && ! -d "$DIR/tests" ]] || report "geliştirme dizini pakette"
[[ -z "$(find "$DIR/vendor" -name .git -print -quit)" ]] || report "vendor içinde .git dizini"
[[ ! -d "$DIR/vendor/phpunit" && ! -d "$DIR/vendor/fakerphp" ]] || report "geliştirme bağımlılığı pakette"

if (( problems > 0 )); then echo "Denetim BAŞARISIZ ($problems sorun)." >&2; exit 1; fi
echo "Gizli bilgi denetimi geçti."
