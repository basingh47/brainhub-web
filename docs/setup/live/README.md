# Live setup

The live site runs on **Northflank** from a **Docker image** built from the [`Dockerfile`](../../../Dockerfile).

- **URL:** https://app.brainhub.dpdns.org ([domain.md](domain.md))
- **Backup URL:** https://p01--brainhub-web--tmhr9998r6n8.code.run
- **Deploys:** from branch `main`, started by hand in Northflank (CI/CD are off). `develop` is never deployed.
- **Health checks:** readiness + liveness on `/up`.
- **Errors:** reported to Sentry ([monitoring.md](monitoring.md)).

| Doc | What it covers |
|---|---|
| [docker.md](docker.md) | How the image is built (two stages), what runs on container start, `.dockerignore`, testing the image locally |
| [deployment.md](deployment.md) | Northflank project, service, MySQL addon, environment variables, secret group, deploys |
| [domain.md](domain.md) | Own domain: DigitalPlat, Cloudflare DNS, Northflank; how to set it up again and renew it |
| [monitoring.md](monitoring.md) | Sentry (errors) and UptimeRobot (is the site up?) |

## Path of a change to the live site

```
merge PR develop → main, then build + deploy in Northflank
   → Northflank builds the Dockerfile      (docker.md)
   → container starts: migrate, optimize   (docker.md)
   → reads variables + DB secret group     (deployment.md)
   → readiness check /up passes, traffic switches (deployment.md)
   → errors reported to Sentry             (monitoring.md)
```
