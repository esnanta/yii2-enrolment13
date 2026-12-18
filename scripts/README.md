# Project scripts

Run all commands from the repository root, not from this directory. The root `taskctl.yaml` is inherited from Yii2 Starter Kit and remains unchanged. All additional tasks use `taskctl.project.yaml` in this directory. Taskctl 1.4.2 is the reference version.

## Hosting tools

Select PHP CLI and web PHP 8.4+ through the hosting panel first. Ensure `make` is available for the inherited environment setup. Run as the hosting account, not root. The bootstrap checks PHP and extensions, reuses Composer 2 and existing Taskctl, installs missing tools under `$HOME/.local/bin`, and installs NVM under `$HOME/.nvm` (pinned installer tag v0.40.3) with Node 24 and bundled npm. Existing NVM is reused. No shell profiles or database settings are changed.

```bash
bash scripts/hosting/install-tools.sh
export PATH="$HOME/.local/bin:$PATH"
taskctl -c scripts/taskctl.project.yaml run tools:check
```

Repeat the PATH export in new sessions or add it to your login profile. To select Node in your own shell:

```bash
export NVM_DIR="$HOME/.nvm"
. "$NVM_DIR/nvm.sh"
nvm use 24
```

Taskctl's npm commands load NVM independently via `node.sh`. On a local machine without NVM they use the available Node 24+ instead. `tools:install` repeats the bootstrap after Taskctl exists; `tools:check` reports versions, including mysql and script when available. It does not test database-engine compatibility. Composer and Taskctl downloads use upstream checksums. NVM is obtained from its official Git repository.

## Local development

```bash
taskctl -c scripts/taskctl.project.yaml run install:local
taskctl -c scripts/taskctl.project.yaml run build:assets
```

Installs development PHP dependencies and npm dependencies, then builds assets. Configure the local web server and database as described in the [installation guide](../docs/project/installation-project.md).

## Hosting installation

Keep the checkout private; create the database and configure `.env` before setup. Use the inherited `make env` target; it preserves an existing `.env`.

```bash
make env
# Edit .env before continuing.
taskctl -c scripts/taskctl.project.yaml run install:hosting
taskctl -c scripts/taskctl.project.yaml run build:assets
taskctl -c scripts/taskctl.project.yaml run env:check-install
```

Hosting dependencies omit Composer development packages but retain npm build dependencies. The environment check accepts generated-key placeholders for a fresh installation.

## Application and project setup

Only for an empty, intended database:

```bash
taskctl -c scripts/taskctl.project.yaml run app:setup
taskctl -c scripts/taskctl.project.yaml run project:setup:plan
# Review the plan before applying.
taskctl -c scripts/taskctl.project.yaml run project:setup
```

Optional tasks: `app:keys` generates application keys; `project:seed` applies optional project seed migrations interactively. Neither is an automatic part of deployment.

## Project updates and legacy data

Stop writers, verify a restorable backup, and rehearse on a private copy before updating production. Do not run app setup on an existing legacy database.

```bash
taskctl -c scripts/taskctl.project.yaml run project:update:plan
# Review target and plan before applying.
taskctl -c scripts/taskctl.project.yaml run project:update
taskctl -c scripts/taskctl.project.yaml run project:update:plan
```

The interactive update uses the Linux `script` utility. If unavailable, use the direct console command documented in the [console guide](../docs/project/console-project.md).

For legacy documents, `project:documents:audit` previews and `project:documents:import` applies the import; see the console guide for prerequisites.

## Hosting publication

```bash
taskctl -c scripts/taskctl.project.yaml run env:check
taskctl -c scripts/taskctl.project.yaml run hosting:deploy
```

Check the requested public directory and confirm the publication target. Deployment only publishes the application; it does not install dependencies or migrate the database. Verify HTTPS, login, storage and upload protection afterward.

## Reuse in other Starter Kit projects

Copy this directory, retain the destination project's root Taskctl configuration, and review PHP/Node requirements and hosting publication assumptions. The `project:*` tasks depend on the destination project's console commands; adapt or remove those that do not exist. Hosting checks and publisher may also contain application-specific assumptions. Review them before use. See the [installation guide](../docs/project/installation-project.md) for full project-specific configuration.
