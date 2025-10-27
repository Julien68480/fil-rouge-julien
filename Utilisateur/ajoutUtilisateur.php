<?php
require_once(__DIR__ . '/identifiant.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // insertion dans la DB
        $sql = "INSERT INTO administrateur (utilisateur, mdp, superAdministrateur)
                VALUES (:utilisateur, :mdp, 0)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':utilisateur' => $_POST['nouvelleUtilisateur'],
            ':mdp' => $_POST['MDPUtilisateur']
        ]);
        $response = 'Utilisateur cree avec succes';
        
    } catch (PDOException $e) {
        $response = 'Erreur lors de la creation de l\'utilisateur : ' . $e->getMessage();
    }
    header('Content-Type: application/json');
    echo ($response);
}
?>
