#!/usr/bin/env bash
# Daily backup of the database and uploaded images. Keeps the last 14 days.
# cPanel → Cron Jobs:  15 2 * * *  bash $HOME/dubaipergola_app/../dubaipergola_app/scripts/cron/backup.sh
set -euo pipefail
APP_DIR="${DP_APP_DIR:-$HOME/dubaipergola_app}"
WEB_DIR="${DP_WEB_DIR:-$HOME/public_html}"
DEST="$APP_DIR/storage/backups"
STAMP="$(date +%Y%m%d-%H%M)"
mkdir -p "$DEST"
DB="$APP_DIR/storage/database.sqlite"
if [ -f "$DB" ]; then
  if command -v sqlite3 >/dev/null; then sqlite3 "$DB" ".backup '$DEST/db-$STAMP.sqlite'"; else cp "$DB" "$DEST/db-$STAMP.sqlite"; fi
  gzip -f "$DEST/db-$STAMP.sqlite"
fi
if [ -d "$WEB_DIR/assets/img/uploads" ]; then
  tar -czf "$DEST/uploads-$STAMP.tar.gz" -C "$WEB_DIR/assets/img" uploads
fi
find "$DEST" -type f \( -name 'db-*.gz' -o -name 'uploads-*.tar.gz' \) -mtime +14 -delete
echo "Backup complete: $STAMP"
