<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="index.css" rel="stylesheet">
    <link href="style.css" rel="stylesheet">
</head>

<body class="body">
    <?php require_once(__DIR__ . '/header.php'); ?>
    <main class="main">
        <h1 class= "donneeClient">Client et commande client:</h1>
        <div class="clientCommande">
            <ul class="infoClient">
                <a href="index.php" class="listeClient">
                    <li>fred</li>
                    <li>fred@gmail.fr</li>
                    <li>5 rue du jardin</li>
                    <li>19 ans</li>
                </a>
            </ul>
            <div class="listeCommandeToute">
                <ul class="listeCommande">
                    <li>Ikea</li>
                    <li>Commande le 25/10/2018</li>
                    <li>Chaine Hi-Fi<a href="https://www.ikea.com/fr/fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Voiture téléguidé<a href="https://www.ikea.com/fr/fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Pistolet à eau<a href="https://www.ikea.com/fr/fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Livraison le 29/10/2018</li>
                    <li>Paiement par Carte Bancaire</li>
                </ul>
                <ul class="listeCommande">
                    <li>Carrefour</li>
                    <li>Commande le 09/03/2014</li>
                    <li>Vélo<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Piscine<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Matela<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Livraison le 29/04/2018</li>
                    <li>Paiement en Cash</li>
                </ul>
            </div>
        </div>
        <div class="clientCommande">
            <ul class="infoClient">
                <li>Van Dame</li>
                <li>leauCestBon@hotmail.fr</li>
                <li>belgique</li>
                <li>57 ans</li>
            </ul>
            <div class="listeCommandeToute">
                <ul class="listeCommande">
                    <li>Ikea</li>
                    <li>Commande le 01/03/2016</li>
                    <li>Chaise Xg3e<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Pc portable Lambda<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Livraison le 02/03/2016</li>
                    <li>Paiement par Virement Bancaire</li>
                </ul>
            </div>
        </div>
        <div class="clientCommande">
            <ul class="infoClient">
                <li>Bourgeois</li>
                <li>florent.bourgeois@uha.fr</li>
                <li>UHA 4.0</li>
                <li>666 ans</li>
            </ul>
            <div class="listeCommandeToute">
                <ul class="listeCommande">
                    <li>Carrefour</li>
                    <li>Commande le 14/01/2018</li>
                    <li>Chaine Hi-Fi<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Casque audio<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Fusil d'assaut<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Livraison le 22/01/2018</li>
                    <li>Paiement par Carte Bancaire</li>
                </ul>
                <ul class="listeCommande">
                    <li>Carrefour</li>
                    <li>Commande le 14/01/2018</li>
                    <li>Chaine Hi-Fi<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Casque audio<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Fusil d'assaut<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                    <li>Livraison le 22/01/2018</li>
                    <li>Paiement par Carte Bancaire</li>
                </ul>
            </div>
            <!-- <div class="client">
            <ul class="infoClient">
                <li>fred</li>
                <li>fred@gmail.fr</li>
                <li>5 rue du jardin</li>
                <li>19 ans</li>
            </ul>
            <ul class="listeCommande">
                <li>Carrefour</li>
                <li>Commande le 04/05/2018</li>
                <li>Star Wars l'intégrale<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                <li>Sabre laser collector<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                <li>PDark vadore va à la plage<a href="https://www.amazon.fr/" target="_blank" class="btn">Rachat</a></li>
                <li>Livraison le 29/10/2018</li>
                <li>Paiement par Carte Bancaire</li>
            </ul>
        </div> -->
    </main>
    <?php require_once(__DIR__ . '/footer.php'); ?>
</body>


</html>