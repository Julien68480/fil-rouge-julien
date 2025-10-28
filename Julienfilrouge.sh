#!/bin/bash

GIT_REPO="ssh://git@git.uha4point0.fr:22222/UHA40/fil-rouge-2024/4.0.1/fil-rouge-julien.git"
GIT_BRANCH="PRO401-9"
SSH_KEY_PATH="${HOME}/.ssh/id_rsa.pub"
XAMPP_PATH="/opt/lampp"
DEST_PATH="${XAMPP_PATH}/htdocs/filrougeJulien"

# Vérifie clé SSH
if [ ! -f "${SSH_KEY_PATH}" ]; then
    echo "SSH Key not found, please generate one in id_rsa.pub and put in your gitlab profile."
    exit 1
else
    echo "SSH Key found!"
fi

# Vérifie XAMPP
if [ ! -d "${XAMPP_PATH}" ]; then
    read -p "XAMPP not found, do you want to install it? (y/n) " reply
    if [ "$reply" == "y" ]; then
        echo "OwO (pas d'install XAMPP auto ici)"
    else
        echo "Please install XAMPP and then start this script."
        exit 1
    fi
else
    echo "XAMPP found!"
fi

# Vérifie git
if ! command -v git >/dev/null; then
    echo "Git not found, please install it."
    exit 1
else
    echo "Git found!"
fi

# Clone ou Pull le projet
if [ -d "$DEST_PATH/.git" ]; then
    read -p "Project already found, do you want to pull it? (y/n) " reply
    if [ "$reply" == "y" ]; then
        cd "$DEST_PATH"
        git pull origin $GIT_BRANCH
        echo "Pulling ok"
    else
        echo "No pull done."
    fi
else
    git clone -b $GIT_BRANCH $GIT_REPO $DEST_PATH
    echo "Copy ok"
fi

firefox http://localhost/filrougeJulien/BaseDeDonne/baseDeDonne.php
