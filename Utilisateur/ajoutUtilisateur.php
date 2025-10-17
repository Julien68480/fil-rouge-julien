<?php
require_once(__DIR__ . '/identifiant.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);

    $sql = "INSERT INTO administrateur (utilisateur, mdp, superAdministrateur)
            VALUES (:utilisateur, :mdp, 0)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':utilisateur' => $_POST['nouvelleUtilisateur'],
        ':mdp' => $_POST['MDPUtilisateur']
    ]);

    echo 'Administrateur ajouté avec succès !<br>
    <a href ="../creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Retour</button></a>
';
}
