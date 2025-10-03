#!/bin/bash

GIT_REPO="ssh://git@git.uha4point0.fr:22222/UHA40/fil-rouge-2024/4.0.1/fil-rouge-julien.git"
SSH_KEY_PATH="${HOME}/.ssh/id_rsa.pub"
TEMP_PATH="/tmp"
XAMPP_PATH="/opt/lampp"

#supprime le dossier avant de le copier

rm -rf //opt/lampp/htdocs/filRougeJulien


# Permet de vérifier la clé ssh
if [ ! -f $SSH_KEY_PATH ]
    then
        echo "SSH Key not found, please generate one in id_rsa.pub and put in your gitlab profile."
        exit 1
    else
        echo "SSH Key found!"
fi; 

# permet de vérifier si XAMPP

if [ ! -d $XAMPP_PATH ]
    then
        read -p "XAMPP not found, do you want to install it? (y/n) " reply
        if [ "$reply" == "y" ]
            then
                # Download XAMPP
                echo "OwO"
        else
            echo "Please install XAMPP and then start this script."
            exit 1
        fi;
    else
        echo "XAMPP found!"
fi;

# Permet de vérifier si git est installer  

if ! command -v git >/dev/null
    then
        echo "Git not found, please install it."
        exit 1
    else
        echo "Git found!"
fi;

if [ -d $XAMPP_PATH/htdocs/filrougeJulien ]
    then
        read -p "Project already found, do you want to reinstall it? (y/n) " reply
        if [ "$reply" == "y" ]
            then
                sudo rm -rf $XAMPP_PATH/htdocs/filrougeJulien
                rm -rf $TEMP_PATH/filrougeJulien
        else
            echo "No need to do anything."
            exit 1
        fi;
fi;


if ! (git clone -b PRO401-7 $GIT_REPO $TEMP_PATH/filrougeJulien) then
    echo "The cloning process failed."
    exit 1
else
    echo "The cloning process was successful."
    if ! (sudo mv -t $XAMPP_PATH/htdocs $TEMP_PATH/filrougeJulien) then
        echo "The copy process failed."
        exit 1
    else
        echo "The copy process was successful."
        if ! (sudo /opt/lampp/lampp start) then
            echo "The server didn't start."
            exit 1
        else
            echo "Here is the link to access the website: http://localhost/Unixu/index.php"
        fi
    fi;
fi
