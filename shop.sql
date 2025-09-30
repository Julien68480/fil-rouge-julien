CREATE DATABASE shop DEFAULT CHARACTER SET utf8mb4;

USE shop;

CREATE TABLE clients(
    id_client INT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100)  NOT NULL,
    pseudo VARCHAR(100) NOT NULL,
    mail VARCHAR(100) NOT NULL,
    adresse VARCHAR(255) NOT NULL,
    age INT NOT NULL
);

CREATE TABLE commandes(
    id_commande INT NOT NULL AUTO_INCREMENT,
    client
    date_commande DATE NOT NULL,
    date_livraison DATE NOT NULL,
    payement VARCHAR(50) NOT NULL,
    enseigne VARCHAR(255) NOT NULL
);