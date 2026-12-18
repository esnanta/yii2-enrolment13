#!/usr/bin/env bash
# Use the hosting NVM installation when present; otherwise use the local Node.
set -eo pipefail
export NVM_DIR="${NVM_DIR:-$HOME/.nvm}"
if [[ -s "$NVM_DIR/nvm.sh" ]]; then
    . "$NVM_DIR/nvm.sh" --no-use
    nvm use 24 >&2
fi
node -e 'process.exit(Number(process.versions.node.split(".")[0]) >= 24 ? 0 : 1)' || { echo 'Node.js 24+ is required' >&2; exit 1; }
exec "$@"
