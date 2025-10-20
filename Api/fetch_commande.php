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
$idCommande=$_GET['id'];

$sqlcommande = 'SELECT *  FROM commandes c JOIN commande_produit cp ON c.id_commande = cp.idCommande JOIN produits p ON cp.idProduit = p.id_produits WHERE idClient=' .$idCommande ;

try {
    $resultats = $mysqlShop->query($sqlcommande)->fetchAll(PDO::FETCH_ASSOC);

    // Regrouper les produits par commande
    $commandes = [];
    foreach ($resultats as $resultat) {
        $id = $resultat['id_commande'];
        if (!isset($commandes[$id])) {
            $commandes[$id] = [
                'id_commande' => $id,
                'client' => $resultat['idClient'],
                'date' => $resultat['date_commande'],
                'dateDeLivraison' => $resultat['date_livraison'],
                'payement' => $resultat['payement'],
                'enseigne' => $resultat['enseigne'],
                'products' => []
            ];
        }
        $commandes[$id]['products'][] = $resultat['produit'];
    }

    // Convertir en tableau indexé
    $commandes = array_values($commandes);

    // Retourner en JSON
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($commandes, JSON_PRETTY_PRINT);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>