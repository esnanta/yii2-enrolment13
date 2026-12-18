#!/usr/bin/env bash
set -e
export PATH="$HOME/.local/bin:$PATH"
php -v
composer --version
taskctl --version
export NVM_DIR="${NVM_DIR:-$HOME/.nvm}"
if [[ -s "$NVM_DIR/nvm.sh" ]]; then
    . "$NVM_DIR/nvm.sh" --no-use
    nvm --version
    nvm use 24
else
    echo 'NVM not installed (run the hosting bootstrap if needed)'
fi
node -v
npm -v
for tool in mysql script; do
    if command -v "$tool" >/dev/null; then "$tool" --version; else echo "$tool not available"; fi
done
