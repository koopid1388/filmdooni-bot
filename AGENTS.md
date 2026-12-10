# Base 44 — repository notes

WordPress theme repository. The theme itself lives in `base-44/` and is packaged as
`base-44.zip` (`cd /app && rm -f base-44.zip && zip -r base-44.zip base-44`).

## Running the preview

```bash
docker compose -f docker-compose.base44.yml up -d
docker compose -f docker-compose.base44.yml logs setup   # install + seed output
```

- `wp` serves WordPress 6.7 + Apache on host port 3000 with `./base-44` bind-mounted at
  `wp-content/themes/base-44`, so template/CSS/JS edits show on the next request.
- `setup` is a one-shot `wordpress:cli` service (runs as uid `33:33`, matching the
  WordPress image's `www-data`) that installs WordPress, activates the theme, installs
  `fa_IR`, sets pretty permalinks and seeds demo content from `.base44/seed.php`.
  It is idempotent — the seed exits when projects already exist.
- Admin login for the sandbox: `admin` / `base44` at `/wp-admin/`.

## Non-obvious gotchas

- The preview proxy terminates TLS and the WordPress image only trusts
  `X-Forwarded-Proto`. `docker-compose.base44.yml` therefore forces `$_SERVER['HTTPS']`
  when `BASE44_PREVIEW_MODE=1`; without it WordPress emits `http://` theme and upload
  URLs, which the browser blocks as mixed content and the site renders unstyled.
- Compose interpolates `$` in `WORDPRESS_CONFIG_EXTRA`; write `$$_SERVER` for `$_SERVER`.
- The site URL is refreshed from `BASE44_PUBLIC_HOST_SUFFIX` on every `up`, so a new
  sandbox host needs `docker compose -f docker-compose.base44.yml up -d` (the `setup`
  service updates the `home`/`siteurl` options).
