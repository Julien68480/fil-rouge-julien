<?php
session_start();

require_once(__DIR__ . '/identifiant.php'); 

try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        $Pseudo,
        $MDP
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}
$identifiantUSER = $_POST['Utilisateur'];
$identifiantMDP = $_POST['motDePasse'];
$sqlconnexions ="SELECT * FROM administrateur where utilisateur=:utilisateur"   ;

try {
    $sth = $mysqlShop->prepare($sqlconnexions);
    $sth->execute(["utilisateur"=>$_POST['Utilisateur']]);
    $user = $sth->fetch(PDO::FETCH_ASSOC);

        if ($user['mdp'] === $identifiantMDP && $user['utilisateur'] === $identifiantUSER) {
            $_SESSION['nomIdentifiant'] = $user['utilisateur'];
            $_SESSION['mdp'] = $user['mdp'];
            $_SESSION['admin'] = $user['superAdministrateur'];
            header("Location: ../Page1.php");
            exit;
        } else {
            // Identifiant incorrect
            echo "<p class='erreurCo'>Erreur Identifiant</p>";
        }
        
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}


?>

