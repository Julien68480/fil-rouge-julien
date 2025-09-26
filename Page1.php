<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="index.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
    <script type="module" src="apicommande.js" defer></script>
</head>

<body class="body">
    <?php require_once(__DIR__ . '/header.php'); ?>
    <main class="main">
        <h1 class="donneeClient">
            Base de donnée client et commande:
        </h1>
        <div class="client">
            <?php require_once(__DIR__ . '/apiclients.php'); ?>
        </div>
    </main>
    <?php require_once(__DIR__ . '/footer.php'); ?>
</body>

</html>