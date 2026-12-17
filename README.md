# Yii2 Enrolment

A Yii2 application for self-service enrolment, event and applicant management, and Excel applicant reports.

## Requirements

| Requirement | Version | Needed for |
| --- | --- | --- |
| PHP | 8.4 or newer | Application and console commands |
| PHP extensions | — | `intl`, `gd`, `pdo_mysql`, `fileinfo`, and `zip` |
| MySQL | 8.4 or newer | Application database |
| Composer | 2.x | PHP dependencies |
| Node.js and npm | 24 or newer | Asset builds |
| Apache | 2.4 or newer | Local development and hosting |
| Taskctl | 1.4.2 (optional) | Setup, update, and publishing shortcuts; see [hosting setup](docs/project/installation-project.md#install-taskctl-optional) |
| MySQL client | — | Legacy database conversion |
| `script` utility | — | Interactive Taskctl legacy updates |

Apache must support rewrite rules; the local configuration also uses `proxy_fcgi`.

## Quickstart

1. Install the requirements above and create an empty MySQL database and user.
2. Clone the repository and create the environment file:

    ```bash
    git clone --branch dev-template https://github.com/esnanta/yii2-enrolment13.git
    cd yii2-enrolment13
    cp .env.dist .env
    ```

3. Configure `.env` for the database and set `DB_TABLE_PREFIX=t_`. For local Apache, configure the frontend, backend, and storage URLs as described in the [local Apache guide](docs/project/installation-project.md#local-apache).
4. Install dependencies, build assets, and run the database setup:

    ```bash
    composer install --prefer-dist --optimize-autoloader
    npm ci
    npm run build
    php console/yii app/setup
    php console/yii project/setup --dry-run
    ```

5. Review the project setup plan and target, then apply it:

    ```bash
    php console/yii project/setup
    ```

6. Configure the [local Apache virtual host](docs/project/installation-project.md#local-apache) and open [http://enrolment.localhost/](http://enrolment.localhost/).

For hosting installation, existing databases, or legacy conversion, follow the [project installation guide](docs/project/installation-project.md) and [project console guide](docs/project/console-project.md). Change the [default account passwords](docs/installation.md#default-accounts) before going live.

## Documentation

### Guides

- [Installation](docs/project/installation-project.md)
- [Configuration](docs/configuration.md)
- [Components](docs/components.md)
- [Console commands](docs/project/console-project.md)
- [Testing](docs/testing.md)
- [FAQ](docs/faq.md)

### Project

- [Contributing](CONTRIBUTING.md)
- [Development workflow](docs/development-workflow.md)
- [Changelog](CHANGELOG.md)
- [Upgrading from 4.x](docs/upgrade-5.0.md)
- [Security policy](SECURITY.md)

## Features

### Enrolment

- Self-service applicant registration and application management
- Event and applicant administration
- Applicant documents, application finalization, and printable application documents
- Excel applicant reports

### Operations

- Yii2 Starter Kit authentication and role-based access control
- Separate project setup, update, seed, and legacy migration workflows
- Hosting checks and a controlled publisher

## Default accounts

The starter-kit setup creates default accounts. See the [installation guide](docs/installation.md#default-accounts) for credentials and roles. Change the passwords before deployment.

## Contributing

Contributions, including documentation improvements, are welcome. Read [CONTRIBUTING.md](CONTRIBUTING.md) and the [development workflow](docs/development-workflow.md) before opening a pull request.

## Questions

Report bugs and request features in the [GitHub issue tracker](https://github.com/esnanta/yii2-enrolment13/issues).

## License

Released under the BSD 3-Clause License. See [LICENSE.md](LICENSE.md).

## See also

- [Yii 2 Guide](https://www.yiiframework.com/doc/guide/2.0/en)
- [Taskctl](https://github.com/taskctl/taskctl)
- [Yii2 Starter Kit](https://github.com/yii-starter-kit/yii2-starter-kit)
