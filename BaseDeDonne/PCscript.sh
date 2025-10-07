#!/bin/bash

 sudo /opt/lampp/lampp start

/opt/lampp/bin/mysql -u root -p << 'EOF'



DROP DATABASE IF EXISTS shop;

CREATE DATABASE shop DEFAULT CHARACTER SET utf8mb4;

USE shop;

CREATE TABLE clients(
    id_client SMALLINT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100)  NOT NULL,
    pseudo VARCHAR(100) NOT NULL,
    mail VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    PRIMARY KEY (id_client)
);

CREATE TABLE commandes(
    id_commande SMALLINT NOT NULL AUTO_INCREMENT,
    id_client SMALLINT NOT NULL,
    date_commande DATE NOT NULL,
    date_livraison DATE NOT NULL,
    payement VARCHAR(50) NOT NULL,
    enseigne VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_commande),
    CONSTRAINT fk_commande_client_id
        FOREIGN KEY (id_client)
        REFERENCES clients(id_client)
);

CREATE TABLE produits(
    id_produit SMALLINT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY (id_produit),
    produit VARCHAR(255) NOT NULL UNIQUE
);

CREATE TABLE commande_produit(
    id_commande SMALLINT NOT NULL ,
    id_produit SMALLINT NOT NULL ,
    PRIMARY KEY (id_commande, id_produit),
    CONSTRAINT fk_produit
        FOREIGN KEY (id_produit)
        REFERENCES produits(id_produit),
    CONSTRAINT fk_commande
        FOREIGN KEY (id_commande)
        REFERENCES commandes(id_commande)
);
EOF


xdg-open http://localhost/tests/Fil_rouge/BaseDeDonne/baseDeDonne.php

