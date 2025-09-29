<?php
session_start();
$nomIdentifiant = "Juju68";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $identifiant = $_POST['identifiant'];
    if ($identifiant === $nomIdentifiant) {
        // Connexion réussie
        $_SESSION['nomIdentifiant'] = $identifiant;
        header("Location: Page1.php");
        exit;
    } else {
        // Identifiant incorrect
        echo "<p class='erreurCo'>Erreur Identifiant</p>";
    }
}
?>