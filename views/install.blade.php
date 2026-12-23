cd "$HOME"

# https://make.wordpress.org/cli/handbook/guides/installing/#recommended-installation
if ! curl -fsSL -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar; then
    echo 'VITO_SSH_ERROR' && exit 1
fi

if ! chmod +x wp-cli.phar; then
    echo 'VITO_SSH_ERROR' && exit 1
fi

# Quick verification using GPG:
if ! curl -fsSL -O https://raw.githubusercontent.com/wp-cli/builds/gh-pages/phar/wp-cli.phar.asc; then
    rm -f wp-cli.phar
    echo 'VITO_SSH_ERROR' && exit 1
fi

curl -fsSL https://raw.githubusercontent.com/wp-cli/builds/gh-pages/wp-cli.pgp | gpg --import

if ! gpg --verify wp-cli.phar.asc wp-cli.phar; then
    rm -f wp-cli.phar wp-cli.phar.asc
    echo 'VITO_SSH_ERROR' && exit 1
fi

if ! sudo mv wp-cli.phar /usr/local/bin/wp; then
    echo 'VITO_SSH_ERROR' && exit 1
fi
rm -f wp-cli.phar.asc

wp --info
