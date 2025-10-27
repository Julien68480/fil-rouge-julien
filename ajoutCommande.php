<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="utf-8">
    <title>Enterprise Resource Planning</title>
    <link href="CSS/index.css" rel="stylesheet">
    <link href="CSS/style.css" rel="stylesheet">
    <script src="javascript/ajoutCommande.js" defer></script>
</head>
<h1>En Dév...</h1>


<?php

$option = ['option' => ['min_range' => 1]];
if (isset($_GET['id_client']) && filter_var($_GET['id_client'], FILTER_VALIDATE_INT, $option) !== false) {
}

require_once(__DIR__ . '/Utilisateur/identifiant.php');

try {
    $mysqlShop = new PDO('mysql:host=localhost;dbname=shop;charset=utf8', $Pseudo, $MDP);
    $mysqlShop->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion base : ' . $e->getMessage());
}
$idClient = $_GET['id_client'];

$stmt = $mysqlShop->prepare('SELECT * FROM clients WHERE id_client = :id');
$stmt->execute(['id' => $idClient]);
$client = $stmt->fetch(PDO::FETCH_ASSOC);
echo "<div class=clientCommande>";
echo "<ul class='infoClient'>";
echo "<li>" . "Nom: " . htmlspecialchars($client['nom']) . "</li>";
echo "<li>" . "Mail: " . htmlspecialchars($client['mail']) . "</li>";
echo "<li>" . "Adresse: " . htmlspecialchars($client['adresse']) . "</li>
        </ul>";

echo '<h2> Rajout commande</h2></br></br>          
<form id="commande" class="commande" method="POST"> 
  <table>';
    foreach ($mysqlShop->query("SELECT produit, id_produits FROM produits") as $produit) {
    echo '<tr><td>'. htmlspecialchars($produit["produit"]) .'</td>
    <td><input type="text" class='. htmlspecialchars($produit['id_produits']) .'  name="produit" placeholder="Quantité"></td></tr>
  ';
    };
echo '</table></br>';

echo '<select name="payement" id="payement">
<option value="">--Payement--</option>
<option value="virementBancaire">Virement bancaire</option>
<option value="carteBancaire">Carte bancaire</option>
<option value="cash">Cash</option>
<option value="cheque">Chéque</option>
</select></br></br>';


echo '<select name="enseigne" id="enseigne">
  <option value="">--Enseigne--</option>
  <option value="carrefour">Carrefour</option>
<option value="pizzaHut">Pizza Hut</option>
<option value="ikea">Ikea</option>
<option value="systemeU">Système U</option>
</select></br></br>';

echo '' . $today = date('j/n/Y');

echo '</br></br><input type="submit" class="btnCommande" id="btnCommande" value="Commande"></br></br>
</form>';


?>


