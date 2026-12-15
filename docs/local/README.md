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

Open [the backend login](http://enrolment.localhost/yii2-enrolment13/backend/sign-in/login).
The virtual host requires the same Apache modules as the Demographic site, including rewrite,
proxy_fcgi, and alias. Confirm the host resolves locally if the browser cannot connect.
