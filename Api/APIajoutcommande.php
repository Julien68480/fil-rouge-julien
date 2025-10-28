<?php
require_once(__DIR__ . '/../Utilisateur/identifiant.php');

try {
    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die(json_encode(['error' => 'Erreur connexion DB: ' . $e->getMessage()]));
}

$json = file_get_contents('php://input');
$data = json_decode($json, true);


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $sqlcommande = "INSERT INTO commandes (idClient, date_commande, payement, enseigne, date_livraison)
                VALUES (:idClient, :date_commande, :payement, :enseigne, :date_livraison)";
        $stmtcommande = $pdo->prepare($sqlcommande);
        $stmtcommande->execute([
            ':idClient' => $data['idClient'],
            ':payement' => $data['payement'],
            ':enseigne' => $data['enseigne'],
            ':date_commande' => date("Y-m-d"),
            ':date_livraison' => NULL,
        ]);
        $id_commande = $pdo->lastInsertId();
        $sqlproduit = "INSERT INTO commande_produit (idCommande, idProduit)
                VALUES (:idCommande, :idProduit)";
        $stmtproduit = $pdo->prepare($sqlproduit);
        foreach ($data['produit'] as $produit) {
            $stmtproduit->execute([
                ':idCommande' => $id_commande,
                ':idProduit' => $produit['produitId'],
            ]);
        }
        echo json_encode([
            'success' => true,
            'message' => 'Commande créée avec succès',
            'id_commande' => $id_commande
        ]);
    } catch (PDOException $e) {
        http_response_code(500);
        echo json_encode([
            'success' => false,
            'error' => 'Erreur lors de la création de la commande : ' . $e->getMessage()
        ]);
    }
}