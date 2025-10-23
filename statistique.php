<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js" defer></script>
    <script type="module" src="javascript/JSstatistiqueProduit.js" defer></script>
</head>

    <?php session_start();
    require_once(__DIR__ . '/footerHeader/header.php'); ?>
    <main class="graph"> 
        <canvas id="pieCanvas" aria-label="pie" role="img"></canvas>
    </main>
    <?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>