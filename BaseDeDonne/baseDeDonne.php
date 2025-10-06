<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="script.js" defer></script>
</head>

<?php
$url = "https://filrouge.uha4point0.fr/V2/shop/clients";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($curl);
curl_close($curl);
$clients = json_decode($data, true);

$url = "https://filrouge.uha4point0.fr/V2/shop/commandes";
$curl = curl_init();
curl_setopt($curl, CURLOPT_URL, $url);
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
$data = curl_exec($curl);
curl_close($curl);
$commandes = json_decode($data, true);


// echo "<h1>Coucou</h1>";
// echo $commandes[2]['payement'];

try {
    $mysqlShop = new PDO(       //permet de se connecter a la base de donnée sql
        'mysql:host=localhost;dbname=shop;charset=utf8',
        'root',
        'coucou'
    );
} catch (Exception $e) {        //permet d'afficher si une erreur se produit
    die('Erreur : ' . $e->getMessage());
}

$mysqlShop->exec('DELETE FROM commandes');
$mysqlShop->exec('DELETE FROM clients');
$mysqlShop->exec('DELETE FROM produits');


$stmtClient = $mysqlShop->prepare('INSERT INTO clients(id_client, nom, pseudo, mail, adresse, age) VALUES (:id_client, :nom, :pseudo, :mail, :adresse, :age)');

foreach ($clients as $client) {
    $stmtClient->execute([
        ':id_client' => $client['id'],
        ':nom' => $client['nom'],
        ':pseudo' => $client['pseudo'],
        ':mail' => $client['mail'],
        ':adresse' => $client['adresse'],
        'age' => $client['age'],
    ]);
}

$stmtCommande = $mysqlShop->prepare('INSERT INTO commandes(id_commande, id_client, date_commande, date_livraison, payement, enseigne) VALUES (:id_commande, :id_client, :date_commande, :date_livraison, :payement, :enseigne)');

foreach ($commandes as $commande) {
    $datecommande = DateTime::createFromFormat('d/m/Y', $commande['date']);
    $datelivraison = DateTime::createFromFormat('d/m/Y', $commande['dateDeLivraison']);
    $stmtCommande->execute([
        ':id_commande' => $commande['id'],
        ':id_client' => $commande['client'],
        ':date_commande' => $datecommande->format('Y-m-d'),
        ':date_livraison' => $datelivraison->format('Y-m-d'),
        ':payement' => $commande['payement'],
        'enseigne' => $commande['enseigne'],
    ]);
}

$stmtProduit = $mysqlShop->prepare('INSERT IGNORE INTO produits(produit) VALUES (:produit)');
foreach ($commandes as $commande) {
    foreach ($commande['products'] as $produit) {
        $stmtProduit->execute([
            ':produit' => $produit,
        ]);
    }
}
