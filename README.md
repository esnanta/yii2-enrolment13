# Yii2 Enrolment

A Yii2 application for self-service enrolment, event and applicant management, and Excel applicant reports.

The frontend shows the current registration deadline and a countdown to the next scheduled event. In the backend, choose **Open during the scheduled period** on a future event to show it on the home page. Activate the event when it should accept registrations.

## Requirements

| Requirement | Version | Needed for |
| --- | --- | --- |
| PHP | 8.4 or newer | Application and console commands |
| PHP extensions | — | `intl`, `gd`, `pdo_mysql`, `fileinfo`, and `zip` |
| MySQL | 8.4 or newer | Application database |
| Composer | 2.x | PHP dependencies |
| Node.js and npm | 24 or newer | Asset builds |
| Apache | 2.4 or newer | Local development and hosting |
| Taskctl | 1.4.2 (optional) | Setup, update, and publishing shortcuts |
| MySQL client | — | Legacy database conversion |
| `script` utility | — | Interactive Taskctl legacy updates |

Apache must support rewrite rules; the local configuration also uses `proxy_fcgi`.

## Quickstart

The [project installation guide](docs/project/installation-project.md) covers local setup and
migration from the old `tx_` database. The [installation and deployment guide](scripts/README.md)
separates inherited Starter Kit commands, project Console operations, and hosting publication.
Use `make env` for environment-file creation; project Taskctl tasks extend rather than replace the
Starter Kit configuration.

- [Local development](docs/project/installation-project.md#local-development), including Apache at `http://enrolment.localhost/`.
- [Manual local legacy migration rehearsal](docs/project/installation-project.md#manual-local-rehearsal-from-the-legacy-sql-fixture), from the disposable SQL fixture through console validation and screen tests.
- [Shared hosting](docs/project/installation-project.md#shared-hosting), including HTTPS publication.

The root `taskctl.yaml` and `Makefile` remain the Starter Kit configuration. Additional project
and hosting tasks and reusable scripts are documented in [Installation and Deployment](scripts/README.md).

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

## Credits and license

Based on [Yii2 Starter Kit](https://github.com/yii-starter-kit/yii2-starter-kit), originally created by [Yevhen Terentiev](https://github.com/trntv). Licensed under [BSD 3-Clause](LICENSE.md).
