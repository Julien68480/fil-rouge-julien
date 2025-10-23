<?php

require_once(__DIR__ . '/../Utilisateur/identifiant.php');

try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}

// Exécution d'une requête SQL qui récupère pour chaque produit le nombre total de commandes associées
$sqlproduit = 'SELECT p.produit, p.color, COUNT(cp.idProduit) AS total
FROM commande_produit cp
JOIN produits p ON cp.idProduit = p.id_produits
GROUP BY p.produit, p.color';

$resultats = $mysqlShop->query($sqlproduit)->fetchAll(PDO::FETCH_ASSOC);


header('Content-Type: application/json; charset=utf-8');
echo json_encode($resultats, JSON_PRETTY_PRINT);
