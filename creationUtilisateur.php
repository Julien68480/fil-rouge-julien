<?php
if (isset($_SESSION['nomIdentifiant'])) {
    if ($_SESSION['admin'] == 1) {
        echo '<a href ="creationUtilisateur.php"><button class="creationUser" id="boutoncreationuser">Créer un utilisateur</button></a>';
    }
}
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="Utilisateur/formulaireCreationUser.js" defer></script>
</head>

<body class="body">

    <div class="wrapper">
        <?php
        session_start();
        require_once(__DIR__ . '/footerHeader/header.php'); ?>
        <main class="main">
            <h1 class="donneeClient">
                Ajout/modification utilisateur:
            </h1></br>
            <div class="formulaireNouvelleUtilisateur">
                <button class="creaUser btn-formulaire" id="creaUser">Créer utilisateur</button>
                </br></br>
                <a href="Administrateur.php"><button class="modifUser btn-formulaire" id="modifUser">Supprimer Utilisateur</button></a></br></br>
                <div class="formulaire"></div></br>
                <a href="Page1.php"><button class="creationUser btn-formulaire" id="boutoncreationuser">Retour</button></a>
            </div>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
    </div>
</body>

</html>