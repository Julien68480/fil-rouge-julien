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

require_once(__DIR__ . '/../Utilisateur/identifiant.php');


try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;charset=utf8',
        'root',
        ''
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}
$mysqlShop->exec("DROP USER IF EXISTS 'Julien'@'localhost'");
$mysqlShop->exec('CREATE USER Julien@"localhost" IDENTIFIED BY"Raisnoco68"'); //création d'un utilisateur
$mysqlShop->exec('GRANT ALL PRIVILEGES ON *.* TO "Julien"@"localhost"');


$mysqlShop->exec('CREATE DATABASE IF NOT EXISTS shop DEFAULT CHARACTER SET utf8mb4');

try {
    $mysqlShop = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion base : ' . $e->getMessage());
}

$mysqlShop->exec("DROP TABLE IF EXISTS administrateur");

$mysqlShop->exec("CREATE TABLE IF NOT EXISTS administrateur(
    id_administrateur SMALLINT NOT NULL AUTO_INCREMENT,
    utilisateur VARCHAR(100)  NOT NULL,
    mdp VARCHAR(100) NOT NULL,
    superAdministrateur BOOLEAN NOT NULL,
    PRIMARY KEY (id_administrateur)
)");

$mysqlShop->exec('INSERT INTO  administrateur(utilisateur, mdp, superAdministrateur) VALUES ("Juju68", "Raisnoco68", 1)');


$mysqlShop->exec("CREATE TABLE IF NOT EXISTS clients(
    id_client SMALLINT NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100)  NOT NULL,
    pseudo VARCHAR(100) NOT NULL,
    mail VARCHAR(100) NOT NULL UNIQUE,
    adresse VARCHAR(255) NOT NULL,
    age INT NOT NULL,
    PRIMARY KEY (id_client)
)");

$mysqlShop->exec("CREATE TABLE IF NOT EXISTS commandes(
    id_commande SMALLINT NOT NULL AUTO_INCREMENT,
    idClient SMALLINT NOT NULL,
    date_commande DATE NOT NULL,
    date_livraison DATE NULL DEFAULT NULL,
    payement VARCHAR(50) NOT NULL,
    enseigne VARCHAR(255) NOT NULL,
    PRIMARY KEY (id_commande),
    CONSTRAINT fk_commande_client_id
        FOREIGN KEY (idClient)
        REFERENCES clients(id_client)
)");

$mysqlShop->exec("CREATE TABLE IF NOT EXISTS produits(
    id_produits SMALLINT NOT NULL AUTO_INCREMENT,
    PRIMARY KEY (id_produits),
    produit VARCHAR(255) NOT NULL UNIQUE,
    color  VARCHAR(15)
)");


$mysqlShop->exec("CREATE TABLE IF NOT EXISTS commande_produit(
    idCommande SMALLINT NOT NULL ,
    idProduit SMALLINT NOT NULL ,
    PRIMARY KEY (idCommande, idProduit),
    CONSTRAINT fk_produit
        FOREIGN KEY (idProduit)
        REFERENCES produits(id_produits),
    CONSTRAINT fk_commande
        FOREIGN KEY (idCommande)
        REFERENCES commandes(id_commande)
)");

$mysqlShop->exec("SET FOREIGN_KEY_CHECKS = 0");

$mysqlShop->exec("TRUNCATE TABLE clients");
$mysqlShop->exec("TRUNCATE TABLE commandes");
$mysqlShop->exec("TRUNCATE TABLE produits");
$mysqlShop->exec("TRUNCATE TABLE commande_produit");

$mysqlShop->exec("SET FOREIGN_KEY_CHECKS = 1");

$stmtClient = $mysqlShop->prepare('INSERT INTO  clients(id_client, nom, pseudo, mail, adresse, age) VALUES (:id_client, :nom, :pseudo, :mail, :adresse, :age)');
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

$stmtCommande = $mysqlShop->prepare('INSERT INTO  commandes(id_commande, idClient, date_commande, date_livraison, payement, enseigne) VALUES (:id_commande, :idClient, :date_commande, :date_livraison, :payement, :enseigne)');

foreach ($commandes as $commande) {
    $datecommande = DateTime::createFromFormat('d/m/Y', $commande['date']);
    $datelivraison = DateTime::createFromFormat('d/m/Y', $commande['dateDeLivraison']);
    $stmtCommande->execute([
        ':id_commande' => $commande['id'],
        ':idClient' => $commande['client'],
        ':date_commande' => $datecommande->format('Y-m-d'),
        ':date_livraison' => $datelivraison->format('Y-m-d'),
        ':payement' => $commande['payement'],
        ':enseigne' => $commande['enseigne'],
    ]);
}


$stmtProduit = $mysqlShop->prepare('INSERT IGNORE INTO produits(produit, color) VALUES (:produit, :color)');
foreach ($commandes as $commande) {
    foreach ($commande['products'] as $produit) {
        $colorCode = sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        $stmtProduit->execute([
            ':produit' => $produit,
            ':color' => $colorCode
        ]);
    }
}

$stmtProduitCommande = $mysqlShop->prepare('INSERT IGNORE INTO commande_produit(idCommande, idProduit) 
VALUES (:id_commande, :id_produits)');

foreach ($commandes as $commande) {
    $id_commande = $commande['id'];
    foreach ($commande['products'] as $nom_produit) {
        // Récupérer le nom du produit
        $stmt = $mysqlShop->prepare('SELECT id_produits FROM produits WHERE produit = :produit');
        $stmt->execute([':produit' => $nom_produit]);
        $produit = $stmt->fetch();
        if ($produit) {
            $stmtProduitCommande->execute([
                ':id_commande' => $id_commande,
                ':id_produits' => $produit['id_produits']
            ]);
        }
    }
}
