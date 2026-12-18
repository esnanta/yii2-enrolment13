#!/usr/bin/env bash
set -euo pipefail
umask 077

fail() { printf 'Error: %s\n' "$*" >&2; exit 1; }
[[ $# -eq 0 ]] || fail 'Usage: bash scripts/hosting/install-taskctl.sh'
[[ $(id -u) != 0 ]] || fail 'Run as the hosting account, not root'

home=$(cd "${HOME:?HOME must be set}" && pwd -P)
bin="$home/.local/bin"
export PATH="$bin:$PATH"

for tool in curl sha256sum tar awk install mktemp uname id mkdir chmod rm; do
    command -v "$tool" >/dev/null || fail "$tool is required"
done
[[ ! -L "$home/.local" && ! -L "$bin" ]] || fail 'Refusing symlinked installation directory'
mkdir -p "$bin"
[[ ! -L "$bin/taskctl" ]] || fail "Refusing symlink: $bin/taskctl"
[[ ! -e "$bin/taskctl" || -f "$bin/taskctl" ]] || fail "Unexpected path: $bin/taskctl"

version=1.4.2
verify_version() {
    local output
    output=$(taskctl --version 2>&1) || fail 'Taskctl is not executable'
    [[ "$output" == "taskctl version $version" ]] ||
        fail "Taskctl $version is required; found: $output. Resolve the existing installation manually."
    printf '%s\n' "$output"
}

if command -v taskctl >/dev/null; then
    verify_version
    printf 'Using existing Taskctl.\n'
    exit 0
elif [[ -e "$bin/taskctl" ]]; then
    fail "Existing Taskctl file is not executable; resolve it manually: $bin/taskctl"
fi

[[ $(uname -s) == Linux ]] || fail 'Automatic Taskctl installation supports Linux only'
case "$(uname -m)" in
    x86_64) arch=amd64 ;;
    i386|i486|i586|i686) arch=386 ;;
    armv6l) arch=armv6 ;;
    armv7l) arch=armv7 ;;
    *) fail 'Unsupported Taskctl architecture; install it manually or use the Bash workflows' ;;
esac

tmp=$(mktemp -d "$bin/.install-taskctl.XXXXXX")
trap 'rm -rf -- "$tmp"' EXIT
download() {
    curl --proto '=https' --proto-redir '=https' --tlsv1.2 -fsSL --retry 2 -o "$2" "$1"
}

asset="taskctl_${version}_linux_$arch.tar.gz"
base="https://github.com/taskctl/taskctl/releases/download/$version"
printf 'Downloading Taskctl %s...\n' "$version"
download "$base/$asset" "$tmp/$asset"
download "$base/checksums.txt" "$tmp/checksums.txt"
checksum=$(awk -v name="$asset" '$2 == name || $2 == "*" name {print $1}' "$tmp/checksums.txt")
[[ "$checksum" =~ ^[a-fA-F0-9]{64}$ ]] || fail 'Missing or invalid Taskctl checksum'
(cd "$tmp" && printf '%s  %s\n' "$checksum" "$asset" | sha256sum -c -)

tar -xOzf "$tmp/$asset" taskctl > "$tmp/taskctl"
chmod 0755 "$tmp/taskctl"
output=$("$tmp/taskctl" --version 2>&1) || fail 'Downloaded Taskctl is not executable'
[[ "$output" == "taskctl version $version" ]] || fail "Unexpected Taskctl version: $output"
install -m 0755 "$tmp/taskctl" "$bin/taskctl"
verify_version
printf 'Installed at %s/taskctl.\n' "$bin"
printf 'Add it to PATH with: export PATH="$HOME/.local/bin:$PATH"\n'
