# Apache local virtual host

The [Enrolment virtual host](enrolment-apache.conf) follows the local Yii2 Demographic Apache
setup. It maps frontend, backend, and storage aliases to their `web` directories, uses the PHP 8.4
FPM socket, and allows local requests.

1. From the repository root, install and enable the site:

   ```bash
   sudo install -m 0644 docs/local/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf &&
   sudo a2ensite enrolment.conf &&
   sudo apache2ctl configtest &&
   sudo systemctl reload apache2
   ```

2. Configure `.env`:

   ```dotenv
   FRONTEND_HOST_INFO=http://enrolment.localhost
   FRONTEND_BASE_URL=
   BACKEND_HOST_INFO=http://enrolment.localhost
   BACKEND_BASE_URL=/yii2-enrolment13/backend
   STORAGE_HOST_INFO=http://enrolment.localhost
   STORAGE_BASE_URL=/yii2-enrolment13/storage
   ```

3. Open the [frontend](http://enrolment.localhost/). Sign in through the [backend](http://enrolment.localhost/yii2-enrolment13/backend/sign-in/login); its root opens the dashboard.

The virtual host requires Apache `rewrite`, `proxy_fcgi`, and `alias` modules. If the site does not load, confirm `enrolment.localhost` resolves locally.

## Debug toolbar runtime

If the toolbar takes several seconds and returns 404 while the page loads, check for Yii
permission errors in `backend/runtime/debug`. A missing request tag can cause six one-second
retries.

On this checkout, PHP-FPM runs as `www-data`. Grant it access only to the Debug runtime directory:

```bash
mkdir -p backend/runtime/debug &&
setfacl -m u:www-data:rwx,g::---,o::--- backend/runtime/debug
```

Keep the Debug IP allowlist. Verify that both the backend page and toolbar load. Debug profiles are local runtime files.
