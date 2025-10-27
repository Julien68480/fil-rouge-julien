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

    <?php
    session_start();
    require_once(__DIR__ . '/footerHeader/header.php'); ?>
    <main class="main">
        <div class="bourseBouton">
            <div class="tradingview-widget-container">
                <div class="tradingview-widget-container__widget"></div>
                <div class="tradingview-widget-copyright"><a href="https://fr.tradingview.com/symbols/IG-CAC/" rel="noopener nofollow" target="_blank"><span class="blue-text">Track all markets on TradingView</span></a></div>
                <script type="text/javascript" src="https://s3.tradingview.com/external-embedding/embed-widget-single-quote.js" async>
                </script>
            </div>
            <a href="statistique.php" target="_blank"><button class="boutonStat" >Statistique</button></a>
            <button class="boutonBDD" id="mon-boutonActua">Actualisation </br>base de données</button>
        </div>
        <h1 class="donneeClient">
            Base de donnée client et commande test:
        </h1>
        <div class="newsClients">
            <div class="news">
                <rssapp-wall id="txmOeBttVdvJq5Lm"></rssapp-wall>
                <script src="https://widget.rss.app/v1/wall.js" type="text/javascript" async></script>
            </div>
            <div class="client">
                <?php require_once(__DIR__ . '/Api/apiclients.php'); ?>
            </div>
        </div>

    </main>

</body>
<?php require_once(__DIR__ . '/footerHeader/footer.php'); ?>

</html>