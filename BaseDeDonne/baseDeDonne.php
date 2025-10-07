<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<?php
$url = "https://filrouge.uha4point0.fr/V2/shop/clients";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($curl);
curl_close($curl);
$clients = json_decode($data, true);

$url = "https://filrouge.uha4point0.fr/V2/shop/commandes";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($curl);
curl_close($curl);
$commandes = json_decode($data, true);


try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;charset=utf8',
        'root',
        'coucou'            //retiré le mdp sur les autres machine
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}
$mysqlShop->exec("DROP USER IF EXISTS 'Julien'@'localhost'");
$mysqlShop->exec('CREATE USER "Julien"@"localhost" IDENTIFIED BY"Raisnoco68"'); //création d'un utilisateur
$mysqlShop->exec('GRANT ALL PRIVILEGES ON *.* TO "Julien"@"localhost"');

$mysqlShop->exec('DROP DATABASE IF EXISTS shop');

$mysqlShop->exec('CREATE DATABASE shop DEFAULT CHARACTER SET utf8mb4');

try {
    $mysqlShop = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', 'Julien', 'Raisnoco68');
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion base : ' . $e->getMessage());
}

$mysqlShop->exec("CREATE TABLE clients(
    id_client SMALLINT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100)  NOT NULL,
    pseudo VARCHAR(100) NOT NULL,
    mail VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    PRIMARY KEY (id_client)
)");
$mysqlShop->exec("CREATE TABLE commandes(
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
)");

$mysqlShop->exec("CREATE TABLE produits(
    id_produit SMALLINT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY (id_produit),
    produit VARCHAR(255) NOT NULL UNIQUE
)");

$mysqlShop->exec("CREATE TABLE commande_produit(
    id_commande SMALLINT NOT NULL ,
    id_produit SMALLINT NOT NULL ,
    PRIMARY KEY (id_commande, id_produit),
    CONSTRAINT fk_produit
        FOREIGN KEY (id_produit)
        REFERENCES produits(id_produit),
    CONSTRAINT fk_commande
        FOREIGN KEY (id_commande)
        REFERENCES commandes(id_commande)
)");

$mysqlShop->exec('DELETE FROM commandes');
$mysqlShop->exec('DELETE FROM clients');
$mysqlShop->exec('DELETE FROM produits');



$stmtClient = $mysqlShop->prepare('INSERT INTO clients(id_client, nom, pseudo, mail, adresse, age) VALUES (:id_client, :nom, :pseudo, :mail, :adresse, :age)');

foreach ($clients as $client) {
    $stmtClient->execute([
        ':id_client' => $client['id'],
        ':nom' => $client['nom'],
        ':pseudo' => $client['pseudo'],
        ':mail' => $client['mail'],
        ':adresse' => $client['adresse'],
        'age' => $client['age'],
    ]);
}

$stmtCommande = $mysqlShop->prepare('INSERT INTO commandes(id_commande, id_client, date_commande, date_livraison, payement, enseigne) VALUES (:id_commande, :id_client, :date_commande, :date_livraison, :payement, :enseigne)');

foreach ($commandes as $commande) {
    $datecommande = DateTime::createFromFormat('d/m/Y', $commande['date']);
    $datelivraison = DateTime::createFromFormat('d/m/Y', $commande['dateDeLivraison']);
    $stmtCommande->execute([
        ':id_commande' => $commande['id'],
        ':id_client' => $commande['client'],
        ':date_commande' => $datecommande->format('Y-m-d'),
        ':date_livraison' => $datelivraison->format('Y-m-d'),
        ':payement' => $commande['payement'],
        'enseigne' => $commande['enseigne'],
    ]);
}

$stmtProduit = $mysqlShop->prepare('INSERT IGNORE INTO produits(produit) VALUES (:produit)');
foreach ($commandes as $commande) {
    foreach ($commande['products'] as $produit) {
        $stmtProduit->execute([
            ':produit' => $produit,
        ]);
    }
}
