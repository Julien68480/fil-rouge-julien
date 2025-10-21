<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="javascript/popupcommande.js" defer></script>
</head>

<body class="body">
        <?php
        session_start();
        unset($_SESSION['admin']);
        require_once(__DIR__ . '/footerHeader/header.php');
        ?>

        <main>
            <form id="connexion" class="connexion" method="POST" action="Utilisateur/identification.php">
                <h2 class="titreIdentification"> Veuillez vous identifier</h2></br></br>
                <input type="text" class="champFormulaire" id="identifiantUSER" name="Utilisateur" placeholder="Utilisateur"></br></br>
                <input type="password" class="champFormulaire" id="identifiantMDP" name="motDePasse" placeholder="Mot de passe"></br></br>
                <input type="submit" class="btnIdentification" id="boutonConnexion" value="Identification"></br></br>
                <p class="infoIndex">Base de donnée client et commande</p>
            </form>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
</body>

</html>