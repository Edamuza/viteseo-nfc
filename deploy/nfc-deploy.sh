#!/usr/bin/env bash
# nfc-deploy: deploy the `production` branch to nfc.viteseo.ph.
#
# Run every minute by nfc-deploy.timer. CI fast-forwards `production` only to
# commits that passed the test suite; this script notices the move and
# deploys it in place:
#
#   lock -> fetch -> checks (clean tree, fast-forward only) -> database
#   backup (only when migrations changed) -> merge -> composer install (only
#   when composer.lock changed) -> migrate (before the reload, so new code
#   never serves against the old schema) -> clear views -> reload PHP-FPM ->
#   health check -> record the commit, or roll the code back.
#
# Rollback restores the previous code. It does not undo database migrations;
# a backup taken just before them is in $STATE/backups.
#
# The installed copy lives at /usr/local/sbin/nfc-deploy, root-owned, and is
# NOT updated by a deploy: a commit can never change the code that runs as
# root. The copy in the repository is the reference; install changes by hand
# (see deploy/README.md).
#
# Usage: nfc-deploy            deploy if production moved
#        nfc-deploy status     show what is live and the last result
set -Eeuo pipefail

APP_DIR=/var/www/nfc.viteseo.ph
APP_USER=nfcapp
BRANCH=production
REMOTE=origin
SITE=nfc.viteseo.ph
PHP_FPM=php8.4-fpm
STATE=/var/lib/nfc-deploy
KEEP_BACKUPS=10
# Manual testing of the rollback path only: a path that must fail the check.
HEALTH_PATH=${NFC_DEPLOY_HEALTH_PATH:-/up}

log() { printf '%s %s\n' "$(date -u +%FT%TZ)" "$*"; }
as_app() { runuser -u "$APP_USER" -- env HOME="$STATE/home" GIT_TERMINAL_PROMPT=0 COMPOSER_NO_INTERACTION=1 "$@"; }
git_app() { as_app git -C "$APP_DIR" "$@"; }
artisan() { as_app php "$APP_DIR/artisan" "$@" --no-interaction; }

status() {
  echo "live commit:   $(git_app rev-parse HEAD)"
  echo "production:    $(git_app rev-parse "$REMOTE/$BRANCH" 2>/dev/null || echo '(not fetched)')"
  echo "last result:   $(cat "$STATE/last-result" 2>/dev/null || echo none)"
  echo "failed commits (skipped until production moves on):"
  sed 's/^/  /' "$STATE/failed" 2>/dev/null || true
}

healthy() {
  # $1: the health path; the rollback check always uses the real one, so a
  # rollback drill reports the site's true state afterwards.
  local path
  for path in "${1:-$HEALTH_PATH}" /; do
    local ok=0
    for _ in 1 2 3 4 5; do
      # Straight to this machine's nginx, past Cloudflare; -k because the
      # origin certificate is meant for Cloudflare, not for curl.
      if curl -fs -k -o /dev/null --max-time 10 \
          --resolve "$SITE:443:127.0.0.1" "https://$SITE$path"; then
        ok=1; break
      fi
      sleep 2
    done
    [ "$ok" = 1 ] || { log "health check failed: https://$SITE$path"; return 1; }
  done
}

install_dependencies() {
  as_app composer --working-dir="$APP_DIR" install --no-dev --prefer-dist \
    --optimize-autoloader --no-progress --no-interaction
}

go_live() {
  artisan view:clear >/dev/null
  systemctl reload "$PHP_FPM"
}

record() {
  printf '%s\n' "$1" | as_app tee "$APP_DIR/storage/app/deployed-sha" >/dev/null
}

main() {
  [ "$(id -u)" = 0 ] || { echo "run as root" >&2; exit 2; }
  install -d -m 0755 "$STATE"
  install -d -m 0700 "$STATE/backups"
  install -d -m 0700 -o "$APP_USER" -g "$APP_USER" "$STATE/home"

  exec 9>/run/lock/nfc-deploy.lock
  flock -n 9 || { log "another deploy is running"; exit 0; }

  [ "${1:-}" = status ] && { status; exit 0; }

  git_app fetch --quiet --prune "$REMOTE" "+refs/heads/$BRANCH:refs/remotes/$REMOTE/$BRANCH"
  local current target
  current=$(git_app rev-parse HEAD)
  target=$(git_app rev-parse "$REMOTE/$BRANCH")

  if [ "$current" = "$target" ]; then
    # First run after install, or after a manual deploy: make sure the
    # version endpoint tells the truth.
    [ "$(cat "$APP_DIR/storage/app/deployed-sha" 2>/dev/null)" = "$current" ] || record "$current"
    exit 0
  fi

  if grep -qx "$target" "$STATE/failed" 2>/dev/null; then
    exit 0   # already failed once; waits for a new commit on production
  fi

  if [ -n "$(git_app status --porcelain --untracked-files=normal)" ]; then
    log "REFUSED $target: the working tree has local changes"
    git_app status --short | head -20
    echo "$target" >> "$STATE/failed"; echo "refused $target dirty-tree" > "$STATE/last-result"
    exit 1
  fi

  if ! git_app merge-base --is-ancestor "$current" "$target"; then
    log "REFUSED $target: not a fast-forward from $current"
    echo "$target" >> "$STATE/failed"; echo "refused $target not-fast-forward" > "$STATE/last-result"
    exit 1
  fi

  local changed lock_changed=0 migrations_changed=0
  changed=$(git_app diff --name-only "$current" "$target")
  grep -qx 'composer.lock' <<<"$changed" && lock_changed=1
  grep -q '^database/migrations/' <<<"$changed" && migrations_changed=1

  log "deploying $current -> $target (composer: $lock_changed, migrations: $migrations_changed)"

  if [ "$migrations_changed" = 1 ]; then
    local db file
    db=$(grep -E '^DB_DATABASE=' "$APP_DIR/.env" | cut -d= -f2- | tr -d '"'"'"'')
    file="$STATE/backups/$(date -u +%Y%m%dT%H%M%SZ)-${target:0:12}.sql.gz"
    mysqldump --single-transaction --quick --routines "$db" | gzip -9 > "$file"
    chmod 0600 "$file"
    log "database backed up to $file"
    # Names start with a UTC timestamp, so name order is age order.
    find "$STATE/backups" -maxdepth 1 -name '*.sql.gz' -print | sort -r \
      | tail -n +$((KEEP_BACKUPS + 1)) | xargs -r rm -f
  fi

  rollback() {
    trap - ERR
    log "ROLLING BACK to $current"
    git_app reset --quiet --hard "$current"
    if [ "$lock_changed" = 1 ]; then install_dependencies || true; fi
    go_live || true
    record "$current"
    echo "$target" >> "$STATE/failed"
    echo "failed $target rolled-back-to $current" > "$STATE/last-result"
    if [ "$migrations_changed" = 1 ]; then
      log "migrations may have run; the database was NOT rolled back. Backup: $STATE/backups"
    fi
    if healthy /up; then log "rollback healthy on $current"; else log "SITE UNHEALTHY AFTER ROLLBACK - needs attention"; fi
    exit 1
  }
  trap rollback ERR

  git_app merge --quiet --ff-only "$target"
  if [ "$lock_changed" = 1 ]; then install_dependencies; fi
  artisan migrate --force
  go_live
  healthy || rollback

  trap - ERR
  record "$target"
  echo "deployed $target" > "$STATE/last-result"
  log "deployed $target"
}

main "$@"
