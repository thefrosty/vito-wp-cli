which wp

if ! sudo rm -f /usr/local/bin/wp; then
    echo 'VITO_SSH_ERROR' && exit 1
fi

if ! rm -rf ~/.wp-cli; then
    echo 'VITO_SSH_ERROR' && exit 1
fi
