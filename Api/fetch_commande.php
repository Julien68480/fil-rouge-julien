<?php

require_once(__DIR__ . '/../Utilisateur/identifiant.php');

try {
    $mysqlShop = new PDO(
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
    // Activer les exceptions d'erreur PDO
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}

// Validation et sécurisation de l'ID client
if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    die('ID client invalide');
}

$idCommande = (int) $_GET['id']; // forcer en entier

// Utilisation d'une requête préparée pour éviter injections SQL
$sqlcommande = $mysqlShop->prepare('
    SELECT * 
    FROM commandes c 
    JOIN commande_produit cp ON c.id_commande = cp.idCommande 
    JOIN produits p ON cp.idProduit = p.id_produits 
    WHERE idClient = :idClient
');

try {
    $sqlcommande->execute([':idClient' => $idCommande]);
    $resultats = $sqlcommande->fetchAll(PDO::FETCH_ASSOC);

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

    $commandes = array_values($commandes);

    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($commandes, JSON_PRETTY_PRINT);

} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>
