# Deploying nfc.viteseo.ph

Pushing to `main` deploys the site. Nothing else to do.

```
push to main ──► CI: tests (PHP 8.4, clean checkout)
                   │ pass
                   ▼
                 CI: promote ── fast-forwards `production` to the tested commit
                   │
                   ▼
   server timer (every minute): nfc-deploy notices `production` moved
                   │
                   ▼
   backup DB (if migrations changed) ► update code ► composer (if lock changed)
   ► migrate ► clear views ► reload PHP-FPM ► health check (/up and /)
                   │ healthy                      │ unhealthy
                   ▼                              ▼
   record commit at /deploy/version        roll code back to previous commit
                   │
                   ▼
                 CI: verify ── waits until /deploy/version shows the commit
```

- A failing test stops everything: `production` does not move, nothing deploys.
- Pull requests run the tests too, but never deploy.
- A failed deploy rolls the code back and turns the CI run red (the verify job).
  Migrations are not rolled back; a database backup taken just before them is
  in `/var/lib/nfc-deploy/backups` (last 10 kept).
- A commit that failed to deploy is not retried. Push a fix and it deploys.
- The server pulls; GitHub holds no key, secret or access to the server.

## On the server

```
nfc-deploy status            # live commit, production commit, last result
journalctl -u nfc-deploy -e  # deploy log
systemctl list-timers nfc-deploy.timer
```

Pause deploys: `systemctl stop nfc-deploy.timer` (start it again to resume).

Roll back to an earlier commit: revert it on `main` and push. That goes
through the tests like any other change. (`production` only moves forward.)

## Installing or changing the agent

The server runs its own root-owned copy of the script, so a commit can never
change what runs as root. After reviewing a change to these files:

```
install -m 0755 -o root -g root deploy/nfc-deploy.sh /usr/local/sbin/nfc-deploy
install -m 0644 deploy/nfc-deploy.service deploy/nfc-deploy.timer /etc/systemd/system/
systemctl daemon-reload
systemctl enable --now nfc-deploy.timer
```
