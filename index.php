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
    <?php require_once(__DIR__ . '/footerHeader/header.php'); ?>
    <main class="main">
        <form id="connexion" class="connexion" method="POST" action="identification.php">
            <h1 class="connexionh1"> Veuillez vous identifier</h1>
            <input type="password" class="identifiant" id="identifiant" name="identifiant">
            <input type="submit" class="boutonConnexion" id="boutonConnexion" value="Identification">
            <p class="infoSite">Base de donnée client et commande</p>
        </form>
    </main>
    <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
</body>

</html>