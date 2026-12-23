#!/bin/sh
# Run from the project root with sh tests/uninstall.sh. Stub both removal commands.
set -u
script=views/uninstall.blade.php
which() { return 1; }
sudo() { echo binary; return "$binary_status"; }
rm() { echo config; return "$config_status"; }

check() {
    binary_status=$1
    config_status=$2
    status=0
    output=$( . "$script" ) || status=$?
    if [ "$status" != "$3" ] || [ "$output" != "$4" ]; then
        printf 'Unexpected exit %s or command sequence:\n%s\n' "$status" "$output" >&2
        exit 1
    fi
}

check 1 0 1 'binary
VITO_SSH_ERROR'
check 0 1 1 'binary
config
VITO_SSH_ERROR'
check 0 0 0 'binary
config'
