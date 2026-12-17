# Apache local virtual host

The local Enrolment site follows the same Apache layout as Yii2 Demographic. Apache reads the
Demographic definition from `/etc/apache2/sites-available/yii2-demographic.conf` and enables it
through `/etc/apache2/sites-enabled/`.

The [Enrolment site definition](enrolment-apache.conf) uses the URL prefixes already configured
in the local environment. It maps the frontend, backend, and storage aliases to their public
`web` directories. It uses the existing PHP 8.4 FPM socket and restricts the site to local
requests. The backend uses the existing Yii and Apache rewrite configuration.

From the repository root, install it with Apache administrator privileges.

```bash
sudo install -m 0644 docs/local/enrolment-apache.conf /etc/apache2/sites-available/enrolment.conf &&
sudo a2ensite enrolment.conf &&
sudo apache2ctl configtest &&
sudo systemctl reload apache2
```

Open the frontend at [http://enrolment.localhost/](http://enrolment.localhost/). Set
`FRONTEND_HOST_INFO=http://enrolment.localhost` and leave `FRONTEND_BASE_URL` empty.
Use `/yii2-enrolment13/backend` and `/yii2-enrolment13/storage` for the backend and storage base URLs on the same host.

Open [the backend login](http://enrolment.localhost/yii2-enrolment13/backend/sign-in/login).
The [backend home](http://enrolment.localhost/yii2-enrolment13/backend/) opens the
dashboard after sign-in. The Yii URL manager maps the backend root to the dashboard.
The Timeline remains available in the sidebar.
The virtual host requires the same Apache modules as the Demographic site, including rewrite,
proxy_fcgi, and alias. Confirm the host resolves locally if the browser cannot connect.

## Debug toolbar runtime

If Debug is enabled and the toolbar endpoint waits several seconds before returning 404,
check whether Yii logged a permission error under `backend/runtime/debug`. The endpoint
waits for the request tag, so a missing tag can trigger six retries of one second each.
The Apache routing and application page can already be working in this case.

On this checkout, PHP-FPM runs as `www-data`. The checkout owner can give that account
access to the Debug directory without changing the application or Apache configuration.
Limit the ACL to the runtime directory that stores the Debug data.

```bash
mkdir -p backend/runtime/debug &&
setfacl -m u:www-data:rwx,g::---,o::--- backend/runtime/debug
```

Keep the existing Debug IP allowlist. Check that a local backend page and the toolbar
endpoint both respond successfully. Debug profiles are local runtime artifacts.
