# Live setup

The live site runs on **Northflank** from a **Docker image** built from the [`Dockerfile`](../../../Dockerfile).

- **URL:** https://p01--brainhub-web--tmhr9998r6n8.code.run
- **Deploys:** every push to `develop` is built and deployed automatically.

| Doc | What it covers |
|---|---|
| [docker.md](docker.md) | How the image is built (two stages), what runs on container start, `.dockerignore`, testing the image locally |
| [deployment.md](deployment.md) | Northflank project, service, MySQL addon, environment variables, secret group, deploys |
| [monitoring.md](monitoring.md) | Sentry error tracking |

## Path of a change to the live site

```
git push (develop)
   → Northflank builds the Dockerfile      (docker.md)
   → container starts: migrate, optimize   (docker.md)
   → reads variables + DB secret group     (deployment.md)
   → /up returns 200, traffic switches     (deployment.md)
```
