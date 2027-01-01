# Domain (DigitalPlat, Cloudflare, Northflank)

BrainHub has its own address: **https://app.brainhub.dpdns.org**. This doc explains how it is set up and how to do it again, for example with a paid domain.

## Status

| Item | Status (31 December 2026) |
|---|---|
| New address with HTTPS | works |
| Old `code.run` address | works, kept as a backup |
| Cloudflare protection (proxy, orange cloud) | **off**, see [Turning on Cloudflare protection](#turning-on-cloudflare-protection) |
| Domain expires | **31 December 2027**, see [Renewing](#renewing) |

## How it works

```
Browser asks for app.brainhub.dpdns.org
        ▼
Cloudflare DNS answers: "it is at Northflank"
        ▼
Northflank sends the request to the service brainhub-web, port 8080
```

| Service | Job | Plan |
|---|---|---|
| [DigitalPlat](https://dash.domain.digitalplat.org/) | gives the name `brainhub.dpdns.org` | free, 1 domain per account |
| [Cloudflare](https://dash.cloudflare.com) | DNS: says where the name goes. Can also protect the site | Free |
| [Northflank](https://app.northflank.com) | runs BrainHub and makes the HTTPS certificate | Sandbox (custom domains are included) |

`app` is a subdomain. It is made in Northflank and Cloudflare only, not in DigitalPlat. The main name `brainhub.dpdns.org` is not used, so it stays free for something else.

## Current settings

**DigitalPlat:** delegation mode **External nameservers**:

- `brianna.ns.cloudflare.com`
- `piotr.ns.cloudflare.com`

**Cloudflare DNS records** (keep both):

| Type | Name | Content | Proxy | Job |
|---|---|---|---|---|
| TXT | `verify-...` | code from Northflank | DNS only | proves to Northflank that the domain is ours |
| CNAME | `app` | `app.brainhub.dpdns.org.basi-s4nq.dns.northflank.app` | DNS only (grey) | sends visitors to Northflank |

**Northflank:** Domains → `brainhub.dpdns.org` → `app` → Backends: project `BrainHub`, service `brainhub-web`, port `8080` (`p01`). Northflank CDN is off.

The row `brainhub.dpdns.org` shows "not verified" in Northflank. That is normal, because the main name is not used.

## Setting up a domain again

Use the new domain instead of `example.com`.

1. **Find the name** at the domain seller and check that it is available. Do not finish yet if it asks for nameservers.
2. **Cloudflare:** Add a domain → `example.com` → **Free** plan → continue without records → copy the **two nameservers**.
3. **Domain seller:** register the name and enter the two Cloudflare nameservers. At DigitalPlat: verify the account (GitHub), choose **External nameservers** and **Free domain slot**.
4. **Cloudflare:** click **I updated my nameservers**. "Pending" is normal; continue.
5. **Northflank:** Domains → **Add domain** → `example.com`, keep both settings on **Individual**. It shows a **TXT** record.
6. **Cloudflare:** DNS → Records → **Add record**, copy the TXT record (see the warning below), save. Then click **Verify** in Northflank.
7. **Northflank:** **Create subdomain** → `app`. It shows a **CNAME** record.
8. **Cloudflare:** add the CNAME record with the proxy **off** (grey cloud). Then click **Verify** in Northflank.
9. **Northflank:** on the `app` page, under **Backends**, choose project, service and port, then click **Update** in that box.
10. Wait a few minutes for the certificate, then do the [checks](#checking).
11. **Northflank:** service → Environment → set `APP_URL` to the new address (no `/` at the end) and restart.
12. Update this doc, [README.md](README.md) and [deployment.md](deployment.md).

> **Record names:** Cloudflare adds the domain by itself. For `brainhub.dpdns.org`, Northflank shows `app.brainhub`, but in Cloudflare you type only `app`. The full name in Cloudflare must contain `brainhub` only once.

## Checking

```bash
dig +short NS brainhub.dpdns.org          # the two Cloudflare nameservers
dig +short CNAME app.brainhub.dpdns.org   # the Northflank target (only while the proxy is off)
curl -I https://app.brainhub.dpdns.org/up # HTTP 200
```

Then log in on the new address and save something.

## Problems

| Problem | Reason and fix |
|---|---|
| Northflank does not verify a record | the name contains the domain twice, the proxy is on, or DNS still remembers the old answer: wait 30 minutes and try again |
| Browser shows a certificate warning | the certificate is not ready: wait a few minutes. Do not log in before it is gone |
| DigitalPlat: "GitHub account is not bound" | log in with email and password first, then connect GitHub in the account settings |
| The domain stopped working | use the `code.run` address, then check the expiry date at DigitalPlat |

## Turning on Cloudflare protection

Not done yet. Do it in this order:

1. **Fix the visitor IP in Laravel first.** The login limit counts wrong tries per email **and IP address**. `trustProxies(at: '*')` trusts only the last proxy, so behind Cloudflare Laravel is expected to see Cloudflare's IP instead of the visitor's. This is not tested yet.
2. Cloudflare → SSL/TLS → **Full (strict)**. "Flexible" can cause problems.
3. Cloudflare → DNS → `app` → proxy **on** (orange cloud).
4. Test the login, the pages and the API.
5. Check that Northflank can still renew its certificate. It checks the address `/.well-known/acme-challenge/`, and Cloudflare must not block it ([Northflank guide](https://northflank.com/docs/v1/application/domains/domain-registrar-guides/add-a-cloudflare-domain-to-northflank)).

If something breaks, set the cloud back to grey.

While the `code.run` address is on, people can still go around Cloudflare. Turn it off only when the phone app and UptimeRobot use the new address.

## Renewing

- Check the renewal rules at DigitalPlat around **1 December 2027**. The dashboard says early renewals use credits, so it may not be free.
- The name is free but not really ours: DigitalPlat can suspend or delete it without notice. Keep the `code.run` address on as a backup.
- For long use, a paid domain is safer. Follow [Setting up a domain again](#setting-up-a-domain-again).
