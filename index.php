<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<body class="body">
    <div class="wrapper">
        <?php require_once(__DIR__ . '/footerHeader/header.php');
        unset($_SESSION['admin']);
        ?>

        <main class="main">
            <form id="connexion" class="connexion" method="POST" action="Utilisateur/identification.php">
                <h1 class="connexionh1"> Veuillez vous identifier</h1>
                <input type="text" class="identifiantUSER" id="identifiantUSER" name="Utilisateur" placeholder="Utilisateur"><br>
                <input type="password" class="identifiantMDP" id="identifiantMDP" name="motDePasse" placeholder="Mot de passe"><br>
                <input type="submit" class="boutonConnexion" id="boutonConnexion" value="Identification">
                <p class="infoSite">Base de donnée client et commande</p>
            </form>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
    </div>
</body>

</html>