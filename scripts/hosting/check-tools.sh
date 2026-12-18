#!/usr/bin/env bash
set -euo pipefail
export PATH="$HOME/.local/bin:$PATH"
export NVM_DIR="${NVM_DIR:-$HOME/.nvm}"

fail() { printf 'Error: %s\n' "$*" >&2; exit 1; }

command -v php >/dev/null || fail 'PHP CLI is required'
php -r 'exit(PHP_VERSION_ID >= 80400 ? 0 : 1);' || fail 'PHP CLI 8.4+ is required'
php -r 'foreach (["intl", "gd", "pdo_mysql", "fileinfo", "zip"] as $ext) { if (!extension_loaded($ext)) { fwrite(STDERR, "Missing PHP extension: $ext\n"); exit(1); } }' ||
    fail 'Required PHP extensions are missing'
php --version | sed -n '1p'
composer_version=$(composer --version --no-ansi) || fail 'Composer is unavailable'
[[ "$composer_version" == "Composer version 2."* ]] || fail 'Composer 2 is required'
printf '%s\n' "$composer_version"
taskctl_version=$(taskctl --version) || fail 'Taskctl is unavailable'
[[ "$taskctl_version" == "taskctl version 1.4.2" ]] || fail 'Taskctl 1.4.2 is required'
printf '%s\n' "$taskctl_version"

[[ -s "$NVM_DIR/nvm.sh" ]] || fail 'NVM is not installed; run the hosting tools installer'
set +u
. "$NVM_DIR/nvm.sh" --no-use
nvm --version
nvm use 24
set -u
node -e 'process.exit(Number(process.versions.node.split(".")[0]) >= 24 ? 0 : 1)' ||
    fail 'Node.js 24+ is required'
node --version
npm --version
command -v make >/dev/null || fail 'Make is required'
make --version | sed -n '1p'

for tool in mysql script; do
    if command -v "$tool" >/dev/null; then
        printf '%s: available\n' "$tool"
        "$tool" --version
    else
        printf '%s: not available\n' "$tool"
    fi
done
