<?php
// session_start();
// if (!isset($_SESSION['nomIdentifiant'])) {
//     header("Location: identification.php");
//     exit;
// }
?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script type="module" src="Api/apicommande.js" defer></script>
    <script type="module" src="BaseDeDonne/ActuBaseDeDonne.js" defer></script>
    <script type="module" src="javascript/popupcommande.js" defer></script>


</head>

<body class="body">

    <div class="wrapper">
        <?php
        session_start();
        require_once(__DIR__ . '/footerHeader/header.php'); ?>
        <main class="main">
            <button class="boutonBDD" id="mon-boutonActua">Actualisation base de données</button>
            <h1 class="donneeClient">
                Base de donnée client et commande:
            </h1>
            <div class="client">
                <?php require_once(__DIR__ . '/Api/apiclients.php'); ?>
            </div>
        </main>
        <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>
    </div>
</body>

</html>