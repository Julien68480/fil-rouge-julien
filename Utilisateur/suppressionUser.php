<?php
session_start();
require_once(__DIR__ . '/identifiant.php'); 

// On informe que la réponse sera au format JSON
header('Content-Type: application/json');

try {
    $mysqlShop = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Activer les exceptions
} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => 'Erreur de connexion : ' . $e->getMessage()]);
    exit;
}

// Vérifier que l’ID est présent
if (!isset($_POST['id'])) {
    echo json_encode(['status' => 'error', 'message' => 'ID manquant']);
    exit;
}

// vérifie que l'id est bien un entier
$id = intval($_POST['id']); 

try {
    $stmt = $mysqlShop->prepare("DELETE FROM administrateur WHERE id_administrateur = ?");

    $success = $stmt->execute([$id]);

    if ($success && $stmt->rowCount() > 0) { //rowCOunt renvoie le nombre de ligne DELETE on vérifie bien qu'il y en a moins une
        // Succès
        echo json_encode(['status' => 'success']);
    } else {
        // Aucun enregistrement supprimé (ID introuvable)
        echo json_encode(['status' => 'error', 'message' => 'Aucun utilisateur supprimé, ID introuvable']);
    }

} catch (Exception $e) {
    // En cas d’erreur SQL, on renvoie le message d’erreur en JSON
    echo json_encode(['status' => 'error', 'message' => 'Erreur SQL : ' . $e->getMessage()]);
}
?>
